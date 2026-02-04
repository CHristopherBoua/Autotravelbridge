<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class CardGateway implements PaymentGatewayInterface
{
    private string $provider;
    private array $config;

    public function __construct(string $provider = 'generic')
    {
        $this->provider = $provider;
        $this->config = config("services.{$provider}", []);
    }

    public function processPayment(array $paymentData): array
    {
        try {
            // Simulation d'un traitement de carte bancaire
            $cardData = $paymentData['card_data'] ?? [];
            
            // Validation basique de la carte
            if (!$this->validateCard($cardData)) {
                return [
                    'success' => false,
                    'error' => 'Données de carte invalides',
                    'transaction_id' => null
                ];
            }

            // Simulation du traitement
            $transactionId = 'CARD_' . time() . '_' . rand(1000, 9999);
            
            // Simuler un délai de traitement
            sleep(1);

            // Simuler un taux de succès de 95%
            $success = rand(1, 100) <= 95;

            if ($success) {
                Log::info('Card payment processed successfully', [
                    'transaction_id' => $transactionId,
                    'amount' => $paymentData['amount'],
                    'provider' => $this->provider
                ]);

                return [
                    'success' => true,
                    'transaction_id' => $transactionId,
                    'status' => 'completed',
                    'response' => [
                        'provider' => $this->provider,
                        'card_type' => $this->detectCardType($cardData['number'] ?? ''),
                        'amount' => $paymentData['amount'],
                        'currency' => $paymentData['currency'] ?? 'EUR'
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Transaction refusée par la banque',
                    'transaction_id' => $transactionId
                ];
            }

        } catch (\Exception $e) {
            Log::error('Card payment failed', [
                'error' => $e->getMessage(),
                'payment_data' => $paymentData
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'transaction_id' => null
            ];
        }
    }

    public function refundPayment(string $transactionId, float $amount): array
    {
        try {
            // Simulation d'un remboursement
            $refundId = 'REFUND_' . time() . '_' . rand(1000, 9999);
            
            Log::info('Card refund processed', [
                'transaction_id' => $transactionId,
                'refund_id' => $refundId,
                'amount' => $amount
            ]);

            return [
                'success' => true,
                'refund_id' => $refundId,
                'status' => 'completed'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function checkPaymentStatus(string $transactionId): array
    {
        try {
            // Simulation de la vérification du statut
            return [
                'success' => true,
                'status' => 'completed',
                'amount' => 100.00,
                'currency' => 'EUR'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function getSupportedMethods(): array
    {
        return [
            'card' => [
                'visa' => 'Visa',
                'mastercard' => 'Mastercard',
                'amex' => 'American Express',
                'discover' => 'Discover',
                'jcb' => 'JCB',
                'unionpay' => 'UnionPay',
                'verve' => 'Verve',
                'maestro' => 'Maestro'
            ]
        ];
    }

    public function isAvailable(): bool
    {
        return true; // Toujours disponible pour les cartes
    }

    public function getName(): string
    {
        return 'Cartes Bancaires';
    }

    public function getIcon(): string
    {
        return 'card-icon.svg';
    }

    private function validateCard(array $cardData): bool
    {
        $required = ['number', 'expiry_month', 'expiry_year', 'cvv'];
        
        foreach ($required as $field) {
            if (empty($cardData[$field])) {
                return false;
            }
        }

        // Validation basique du numéro de carte (algorithme de Luhn)
        return $this->luhnCheck($cardData['number']);
    }

    private function luhnCheck(string $number): bool
    {
        $number = preg_replace('/\D/', '', $number);
        
        if (strlen($number) < 13 || strlen($number) > 19) {
            return false;
        }

        $sum = 0;
        $length = strlen($number);
        $parity = $length % 2;

        for ($i = 0; $i < $length; $i++) {
            $digit = $number[$i];
            
            if ($i % 2 == $parity) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }
            
            $sum += $digit;
        }

        return ($sum % 10) == 0;
    }

    private function detectCardType(string $number): string
    {
        $number = preg_replace('/\D/', '', $number);
        
        // Patterns pour détecter le type de carte
        $patterns = [
            'visa' => '/^4/',
            'mastercard' => '/^5[1-5]/',
            'amex' => '/^3[47]/',
            'discover' => '/^6(?:011|5)/',
            'jcb' => '/^(?:2131|1800|35\d{3})/',
            'unionpay' => '/^62/',
            'verve' => '/^506/',
            'maestro' => '/^(5018|5020|5038|6304|6759|6761|6763)/'
        ];

        foreach ($patterns as $type => $pattern) {
            if (preg_match($pattern, $number)) {
                return $type;
            }
        }

        return 'unknown';
    }
} 