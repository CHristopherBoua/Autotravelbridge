<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Booking;
use App\Services\GdsService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function __construct(
        private GdsService $gdsService,
        private PaymentService $paymentService
    ) {}

    public function searchFlights(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'origin' => 'required|string|size:3',
                'destination' => 'required|string|size:3',
                'departure_date' => 'required|date|after:today',
                'return_date' => 'nullable|date|after:departure_date',
                'passengers' => 'required|array',
                'passengers.adults' => 'required|integer|min:1',
                'passengers.children' => 'nullable|integer|min:0',
                'passengers.infants' => 'nullable|integer|min:0',
                'class' => 'nullable|string|in:economy,business,first',
                'provider' => 'nullable|string|in:sabre,amadeus,galileo'
            ]);

            $searchCriteria = array_merge($validated, [
                'provider' => $validated['provider'] ?? 'sabre'
            ]);

            $result = $this->gdsService->searchFlights($searchCriteria);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'data' => $result['data'],
                    'provider' => $result['provider']
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => $result['error']
                ], 400);
            }
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la recherche de vols'
            ], 500);
        }
    }

    public function createBooking(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'agency_code' => 'required|string',
                'flight_details' => 'required|array',
                'passengers' => 'required|array',
                'customer_name' => 'required|string',
                'customer_email' => 'required|email',
                'customer_phone' => 'required|string',
                'travel_date' => 'required|date|after:today',
                'total_amount' => 'required|numeric|min:0'
            ]);

            // Vérifier l'agence
            $agency = Agency::where('code', $validated['agency_code'])
                           ->where('status', 'active')
                           ->first();

            if (!$agency) {
                return response()->json([
                    'success' => false,
                    'error' => 'Agence non trouvée ou inactive'
                ], 404);
            }

            // Calculer les montants
            $commissionAmount = $agency->getCommissionAmount($validated['total_amount']);
            $netAmount = $validated['total_amount'] - $commissionAmount;

            // Créer la réservation
            $booking = Booking::create([
                'agency_id' => $agency->id,
                'reference' => 'BK' . time() . Str::random(6),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'passengers' => $validated['passengers'],
                'flight_details' => $validated['flight_details'],
                'total_amount' => $validated['total_amount'],
                'commission_amount' => $commissionAmount,
                'net_amount' => $netAmount,
                'status' => 'pending',
                'payment_status' => 'pending',
                'booking_date' => now(),
                'travel_date' => $validated['travel_date']
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'booking_id' => $booking->id,
                    'reference' => $booking->reference,
                    'total_amount' => $booking->total_amount,
                    'commission_amount' => $booking->commission_amount,
                    'net_amount' => $booking->net_amount,
                    'status' => $booking->status
                ]
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la création de la réservation'
            ], 500);
        }
    }

    public function processPayment(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'booking_reference' => 'required|string',
                'payment_method' => 'required|string',
                'payment_provider' => 'required|string',
                'currency' => 'nullable|string|size:3',
                'payment_method_id' => 'required|string',
                'return_url' => 'nullable|url'
            ]);

            $booking = Booking::where('reference', $validated['booking_reference'])
                             ->with('agency')
                             ->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'error' => 'Réservation non trouvée'
                ], 404);
            }

            if ($booking->payment_status === 'paid') {
                return response()->json([
                    'success' => false,
                    'error' => 'Paiement déjà effectué'
                ], 400);
            }

            $paymentData = [
                'payment_method' => $validated['payment_method'],
                'provider' => $validated['payment_provider'],
                'currency' => $validated['currency'] ?? 'EUR',
                'payment_method_id' => $validated['payment_method_id'],
                'return_url' => $validated['return_url'] ?? null
            ];

            $result = $this->paymentService->processPayment($booking, $paymentData);

            if ($result['success']) {
                // Émettre automatiquement le billet dans le GDS
                $gdsResult = $this->gdsService->createBooking($booking);
                
                if ($gdsResult['success']) {
                    // Émettre le ticket
                    $ticketResult = $this->gdsService->issueTicket($booking);
                }

                return response()->json([
                    'success' => true,
                    'data' => [
                        'payment_id' => $result['payment_id'],
                        'transaction_id' => $result['transaction_id'],
                        'split_details' => $result['split_details'],
                        'booking_status' => $booking->fresh()->status,
                        'pnr' => $booking->fresh()->pnr,
                        'ticket_number' => $booking->fresh()->ticket_number
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => $result['error']
                ], 400);
            }

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors du traitement du paiement'
            ], 500);
        }
    }

    public function getBookingStatus(string $reference): JsonResponse
    {
        try {
            $booking = Booking::where('reference', $reference)
                             ->with(['agency', 'payments', 'gdsTransactions'])
                             ->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'error' => 'Réservation non trouvée'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'reference' => $booking->reference,
                    'status' => $booking->status,
                    'payment_status' => $booking->payment_status,
                    'pnr' => $booking->pnr,
                    'ticket_number' => $booking->ticket_number,
                    'customer_name' => $booking->customer_name,
                    'total_amount' => $booking->total_amount,
                    'booking_date' => $booking->booking_date,
                    'travel_date' => $booking->travel_date,
                    'agency' => [
                        'name' => $booking->agency->name,
                        'code' => $booking->agency->code
                    ],
                    'payments' => $booking->payments->map(function($payment) {
                        return [
                            'id' => $payment->id,
                            'status' => $payment->status,
                            'amount' => $payment->amount,
                            'transaction_id' => $payment->transaction_id
                        ];
                    })
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération du statut'
            ], 500);
        }
    }
} 