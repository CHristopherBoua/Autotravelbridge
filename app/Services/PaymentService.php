<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\Payment\PaymentManager;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    public function __construct(
        private PaymentManager $paymentManager
    ) {}

    public function processPayment(Booking $booking, array $paymentData): array
    {
        try {
            // Calculer les montants
            $commissionAmount = $booking->agency->getCommissionAmount($booking->total_amount);
            $netAmount = $booking->total_amount - $commissionAmount;
            
            // Créer le paiement
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'agency_id' => $booking->agency_id,
                'payment_reference' => 'PAY' . time() . rand(1000, 9999),
                'amount' => $booking->total_amount,
                'currency' => $paymentData['currency'] ?? 'EUR',
                'payment_method' => $paymentData['payment_method'],
                'payment_provider' => $paymentData['provider'] ?? 'stripe',
                'commission_amount' => $commissionAmount,
                'net_amount' => $netAmount,
                'status' => 'pending'
            ]);

            // Traiter le paiement via Omnipay
            $result = $this->paymentManager->processPayment($payment, $paymentData);
            
            if ($result['success']) {
                $payment->update([
                    'status' => 'successful',
                    'transaction_id' => $result['transaction_id'],
                    'gateway_response' => $result['response'],
                    'processed_at' => now()
                ]);

                // Mettre à jour le statut du booking
                $booking->update(['payment_status' => 'paid']);

                // Effectuer le split automatique
                $this->performSplitPayment($payment);

                return [
                    'success' => true,
                    'payment_id' => $payment->id,
                    'transaction_id' => $result['transaction_id'],
                    'payment_url' => $result['payment_url'] ?? null,
                    'split_details' => [
                        'total' => $booking->total_amount,
                        'commission' => $commissionAmount,
                        'net' => $netAmount
                    ]
                ];
            } else {
                $payment->update([
                    'status' => 'failed',
                    'gateway_response' => $result['response'] ?? ['error' => $result['error']]
                ]);

                return [
                    'success' => false,
                    'error' => $result['error']
                ];
            }
        } catch (\Exception $e) {
            Log::error('Payment processing failed', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function verifyPayment(string $transactionId, string $provider): array
    {
        return $this->paymentManager->verifyPayment($transactionId, $provider);
    }

    public function refundPayment(string $transactionId, float $amount, string $provider): array
    {
        return $this->paymentManager->refundPayment($transactionId, $amount, $provider);
    }

    public function getPaymentMethods(): array
    {
        return [
            'card' => 'Carte bancaire',
            'mobile_money' => 'Mobile Money',
            'bank_transfer' => 'Virement bancaire',
            'digital_wallet' => 'Portefeuille digital',
            'paypal' => 'PayPal'
        ];
    }

    public function getAvailableProviders(): array
    {
        return $this->paymentManager->getAvailableGateways();
    }

    public function getSupportedMethods(string $provider): array
    {
        return $this->paymentManager->getSupportedMethods($provider);
    }

    private function performSplitPayment(Payment $payment): void
    {
        try {
            // Split automatique vers IATA/BSP
            $this->transferToIata($payment->net_amount, $payment);
            
            // Split automatique vers l'agence
            $this->transferToAgency($payment->commission_amount, $payment);
            
            Log::info('Split payment completed', [
                'payment_id' => $payment->id,
                'net_amount' => $payment->net_amount,
                'commission_amount' => $payment->commission_amount
            ]);
        } catch (\Exception $e) {
            Log::error('Split payment failed', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function transferToIata(float $amount, Payment $payment): void
    {
        // Simulation du transfert vers IATA/BSP
        // En production, ceci utiliserait une carte virtuelle ou un compte dédié
        Log::info('Transfer to IATA/BSP', [
            'amount' => $amount,
            'payment_id' => $payment->id,
            'booking_id' => $payment->booking_id
        ]);
    }

    private function transferToAgency(float $amount, Payment $payment): void
    {
        // Simulation du transfert vers l'agence
        // En production, ceci utiliserait Stripe Connect ou une API bancaire
        Log::info('Transfer to Agency', [
            'amount' => $amount,
            'payment_id' => $payment->id,
            'agency_id' => $payment->agency_id
        ]);
    }
} 