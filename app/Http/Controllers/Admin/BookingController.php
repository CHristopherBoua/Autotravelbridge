<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $bookings = Booking::with(['agency', 'payments'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $bookings->map(function ($booking) {
                    return [
                        'id' => $booking->id,
                        'reference' => $booking->reference,
                        'customer_name' => $booking->customer_name,
                        'customer_email' => $booking->customer_email,
                        'agency' => [
                            'id' => $booking->agency->id,
                            'name' => $booking->agency->name,
                            'code' => $booking->agency->code
                        ],
                        'total_amount' => $booking->total_amount,
                        'commission_amount' => $booking->commission_amount,
                        'net_amount' => $booking->net_amount,
                        'status' => $booking->status,
                        'payment_status' => $booking->payment_status,
                        'pnr' => $booking->pnr,
                        'ticket_number' => $booking->ticket_number,
                        'booking_date' => $booking->booking_date,
                        'travel_date' => $booking->travel_date,
                        'created_at' => $booking->created_at
                    ];
                })
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors du chargement des réservations'
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $booking = Booking::with(['agency', 'payments', 'gdsTransactions'])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $booking->id,
                    'reference' => $booking->reference,
                    'customer_name' => $booking->customer_name,
                    'customer_email' => $booking->customer_email,
                    'customer_phone' => $booking->customer_phone,
                    'passengers' => $booking->passengers,
                    'flight_details' => $booking->flight_details,
                    'agency' => [
                        'id' => $booking->agency->id,
                        'name' => $booking->agency->name,
                        'code' => $booking->agency->code,
                        'email' => $booking->agency->email
                    ],
                    'total_amount' => $booking->total_amount,
                    'commission_amount' => $booking->commission_amount,
                    'net_amount' => $booking->net_amount,
                    'status' => $booking->status,
                    'payment_status' => $booking->payment_status,
                    'pnr' => $booking->pnr,
                    'ticket_number' => $booking->ticket_number,
                    'gds_response' => $booking->gds_response,
                    'booking_date' => $booking->booking_date,
                    'travel_date' => $booking->travel_date,
                    'created_at' => $booking->created_at,
                    'payments' => $booking->payments->map(function ($payment) {
                        return [
                            'id' => $payment->id,
                            'payment_reference' => $payment->payment_reference,
                            'amount' => $payment->amount,
                            'status' => $payment->status,
                            'payment_method' => $payment->payment_method,
                            'payment_provider' => $payment->payment_provider,
                            'transaction_id' => $payment->transaction_id,
                            'processed_at' => $payment->processed_at
                        ];
                    }),
                    'gds_transactions' => $booking->gdsTransactions->map(function ($transaction) {
                        return [
                            'id' => $transaction->id,
                            'gds_provider' => $transaction->gds_provider,
                            'operation_type' => $transaction->operation_type,
                            'status' => $transaction->status,
                            'processed_at' => $transaction->processed_at
                        ];
                    })
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Réservation non trouvée'
            ], 404);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status' => 'sometimes|in:pending,confirmed,cancelled',
                'payment_status' => 'sometimes|in:pending,paid,failed,refunded',
                'pnr' => 'sometimes|string',
                'ticket_number' => 'sometimes|string'
            ]);

            $booking = Booking::findOrFail($id);
            $booking->update($validated);

            return response()->json([
                'success' => true,
                'data' => $booking,
                'message' => 'Réservation mise à jour avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la mise à jour'
            ], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $booking = Booking::findOrFail($id);
            $booking->delete();

            return response()->json([
                'success' => true,
                'message' => 'Réservation supprimée avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la suppression'
            ], 500);
        }
    }
} 