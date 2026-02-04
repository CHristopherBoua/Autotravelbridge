<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\Payment\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentManager $paymentManager
    ) {}

    public function getPaymentMethods(Request $request): JsonResponse
    {
        try {
            $region = $request->get('region', 'global');
            $methods = $this->paymentManager->getPaymentMethodsByRegion($region);
            $gateways = $this->paymentManager->getAvailableGateways();

            return response()->json([
                'success' => true,
                'data' => [
                    'methods' => $methods,
                    'gateways' => $gateways,
                    'region' => $region
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération des méthodes de paiement'
            ], 500);
        }
    }

    public function processPayment(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'booking_reference' => 'required|string',
                'payment_method' => 'required|string',
                'payment_provider' => 'required|string|in:stripe,paypal,flutterwave,paystack',
                'currency' => 'nullable|string|size:3',
                'payment_method_id' => 'nullable|string',
                'return_url' => 'nullable|url',
                'cancel_url' => 'nullable|url',
                'metadata' => 'nullable|array'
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
                'provider' => $validated['payment_provider'],
                'payment_method' => $validated['payment_method'],
                'currency' => $validated['currency'] ?? 'EUR',
                'payment_method_id' => $validated['payment_method_id'] ?? null,
                'return_url' => $validated['return_url'] ?? null,
                'cancel_url' => $validated['cancel_url'] ?? null,
                'metadata' => $validated['metadata'] ?? []
            ];

            $result = $this->paymentManager->processPayment($booking, $paymentData);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'payment_id' => $result['payment_id'],
                        'transaction_id' => $result['transaction_id'],
                        'payment_url' => $result['payment_url'],
                        'split_details' => $result['split_details'],
                        'booking_status' => $booking->fresh()->status,
                        'message' => 'Paiement traité avec succès'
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

    public function verifyPayment(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'transaction_id' => 'required|string',
                'provider' => 'required|string|in:stripe,paypal,flutterwave,paystack'
            ]);

            $result = $this->paymentManager->verifyPayment(
                $validated['transaction_id'],
                $validated['provider']
            );

            return response()->json([
                'success' => $result['success'],
                'data' => $result
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la vérification du paiement'
            ], 500);
        }
    }

    public function refundPayment(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'transaction_id' => 'required|string',
                'provider' => 'required|string|in:stripe,paypal,flutterwave,paystack',
                'amount' => 'required|numeric|min:0.01',
                'reason' => 'nullable|string'
            ]);

            $result = $this->paymentManager->refundPayment(
                $validated['transaction_id'],
                $validated['amount'],
                $validated['provider']
            );

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'refund_id' => $result['refund_id'],
                        'status' => $result['status'],
                        'amount' => $validated['amount'],
                        'message' => 'Remboursement traité avec succès'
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
                'error' => 'Erreur lors du remboursement'
            ], 500);
        }
    }

    public function getPaymentStatus(string $reference): JsonResponse
    {
        try {
            $booking = Booking::where('reference', $reference)
                             ->with(['payments', 'agency'])
                             ->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'error' => 'Réservation non trouvée'
                ], 404);
            }

            $latestPayment = $booking->payments()->latest()->first();

            return response()->json([
                'success' => true,
                'data' => [
                    'booking_reference' => $booking->reference,
                    'payment_status' => $booking->payment_status,
                    'total_amount' => $booking->total_amount,
                    'latest_payment' => $latestPayment ? [
                        'id' => $latestPayment->id,
                        'payment_reference' => $latestPayment->payment_reference,
                        'amount' => $latestPayment->amount,
                        'status' => $latestPayment->status,
                        'payment_method' => $latestPayment->payment_method,
                        'payment_provider' => $latestPayment->payment_provider,
                        'transaction_id' => $latestPayment->transaction_id,
                        'processed_at' => $latestPayment->processed_at
                    ] : null,
                    'agency' => [
                        'name' => $booking->agency->name,
                        'code' => $booking->agency->code
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération du statut'
            ], 500);
        }
    }

    public function webhook(Request $request, string $provider): JsonResponse
    {
        try {
            $gateway = $this->paymentManager->getGateway($provider);
            
            if (!$gateway) {
                return response()->json([
                    'success' => false,
                    'error' => 'Passerelle non supportée'
                ], 400);
            }

            // Traiter le webhook selon la passerelle
            $webhookData = $request->all();
            
            // Log du webhook pour debug
            \Log::info("Webhook received from {$provider}", $webhookData);

            // Traitement spécifique selon la passerelle
            switch ($provider) {
                case 'stripe':
                    return $this->handleStripeWebhook($webhookData);
                case 'paypal':
                    return $this->handlePayPalWebhook($webhookData);
                case 'flutterwave':
                    return $this->handleFlutterwaveWebhook($webhookData);
                case 'paystack':
                    return $this->handlePaystackWebhook($webhookData);
                default:
                    return response()->json([
                        'success' => false,
                        'error' => 'Passerelle non supportée'
                    ], 400);
            }

        } catch (\Exception $e) {
            \Log::error("Webhook error for {$provider}", [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Erreur lors du traitement du webhook'
            ], 500);
        }
    }

    private function handleStripeWebhook(array $data): JsonResponse
    {
        // Traitement du webhook Stripe
        if (isset($data['type']) && $data['type'] === 'payment_intent.succeeded') {
            $paymentIntent = $data['data']['object'];
            $bookingId = $paymentIntent['metadata']['booking_id'] ?? null;
            
            if ($bookingId) {
                $booking = Booking::find($bookingId);
                if ($booking) {
                    $booking->update(['payment_status' => 'paid']);
                }
            }
        }

        return response()->json(['success' => true]);
    }

    private function handlePayPalWebhook(array $data): JsonResponse
    {
        // Traitement du webhook PayPal
        if (isset($data['event_type']) && $data['event_type'] === 'PAYMENT.CAPTURE.COMPLETED') {
            $payment = $data['resource'];
            // Traitement du paiement PayPal
        }

        return response()->json(['success' => true]);
    }

    private function handleFlutterwaveWebhook(array $data): JsonResponse
    {
        // Traitement du webhook Flutterwave
        if (isset($data['status']) && $data['status'] === 'successful') {
            $txRef = $data['txRef'] ?? null;
            if ($txRef) {
                // Vérifier et traiter le paiement
                $result = $this->paymentManager->verifyPayment($txRef, 'flutterwave');
            }
        }

        return response()->json(['success' => true]);
    }

    private function handlePaystackWebhook(array $data): JsonResponse
    {
        // Traitement du webhook Paystack
        if (isset($data['event']) && $data['event'] === 'charge.success') {
            $reference = $data['data']['reference'] ?? null;
            if ($reference) {
                // Vérifier et traiter le paiement
                $result = $this->paymentManager->verifyPayment($reference, 'paystack');
            }
        }

        return response()->json(['success' => true]);
    }
} 