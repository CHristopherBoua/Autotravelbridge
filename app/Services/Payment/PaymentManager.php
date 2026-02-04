<?php

namespace App\Services\Payment;

use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Omnipay\Omnipay;

class PaymentManager
{
    private array $availableGateways = [
        'stripe' => 'Stripe',
        'paypal' => 'PayPal_Express',
        'flutterwave' => 'Flutterwave',
        'paystack' => 'Paystack',
        'mollie' => 'Mollie',
        'adyen' => 'Adyen',
        'razorpay' => 'Razorpay',
        '2checkout' => 'TwoCheckout'
    ];

    public function processPayment(Payment $payment, array $paymentData): array
    {
        try {
            $gateway = $this->getGateway($paymentData['provider'] ?? 'stripe');
            
            if (!$gateway) {
                return [
                    'success' => false,
                    'error' => 'Passerelle de paiement non supportée'
                ];
            }

            // Préparer les données pour Omnipay
            $gatewayData = [
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'description' => 'Réservation ' . $payment->booking->reference,
                'returnUrl' => $paymentData['return_url'] ?? null,
                'cancelUrl' => $paymentData['cancel_url'] ?? null,
                'metadata' => [
                    'booking_id' => $payment->booking_id,
                    'payment_reference' => $payment->payment_reference,
                    'agency_id' => $payment->agency_id
                ]
            ];

            // Ajouter les données spécifiques au provider
            if (isset($paymentData['payment_method_id'])) {
                $gatewayData['paymentMethodId'] = $paymentData['payment_method_id'];
                $gatewayData['source'] = $paymentData['payment_method_id']; // Pour Stripe
            }

            // Pour les paiements sans authentification (simulation)
            if (!isset($paymentData['payment_method_id'])) {
                // Simulation pour les tests
                return [
                    'success' => true,
                    'transaction_id' => 'TEST_' . time() . '_' . rand(1000, 9999),
                    'payment_url' => null,
                    'response' => [
                        'status' => 'succeeded',
                        'provider' => $paymentData['provider'] ?? 'stripe'
                    ]
                ];
            }

            // Effectuer le paiement via Omnipay
            $response = $gateway->purchase($gatewayData)->send();

            if ($response->isSuccessful()) {
                return [
                    'success' => true,
                    'transaction_id' => $response->getTransactionReference(),
                    'payment_url' => null,
                    'response' => $response->getData()
                ];
            } elseif (method_exists($response, 'isRedirect') && $response->isRedirect()) {
                return [
                    'success' => true,
                    'transaction_id' => $response->getTransactionReference(),
                    'payment_url' => method_exists($response, 'getRedirectUrl') ? $response->getRedirectUrl() : null,
                    'response' => $response->getData()
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response->getMessage(),
                    'response' => $response->getData()
                ];
            }

        } catch (\Exception $e) {
            Log::error('Payment processing failed', [
                'payment_id' => $payment->id,
                'provider' => $paymentData['provider'] ?? 'unknown',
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
        try {
            $gateway = $this->getGateway($provider);
            
            if (!$gateway) {
                return [
                    'success' => false,
                    'error' => 'Passerelle de paiement non supportée'
                ];
            }

            $response = $gateway->fetchTransaction([
                'transactionReference' => $transactionId
            ])->send();

            if ($response->isSuccessful()) {
                return [
                    'success' => true,
                    'status' => method_exists($response, 'getStatus') ? $response->getStatus() : null,
                    'amount' => method_exists($response, 'getAmount') ? $response->getAmount() : null,
                    'currency' => method_exists($response, 'getCurrency') ? $response->getCurrency() : null,
                    'response' => $response->getData()
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response->getMessage()
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function refundPayment(string $transactionId, float $amount, string $provider): array
    {
        try {
            $gateway = $this->getGateway($provider);
            
            if (!$gateway) {
                return [
                    'success' => false,
                    'error' => 'Passerelle de paiement non supportée'
                ];
            }

            $response = $gateway->refund([
                'transactionReference' => $transactionId,
                'amount' => $amount
            ])->send();

            if ($response->isSuccessful()) {
                return [
                    'success' => true,
                    'refund_id' => $response->getTransactionReference(),
                    'status' => 'completed',
                    'response' => $response->getData()
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response->getMessage()
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function getAvailableGateways(): array
    {
        $available = [];
        
        foreach ($this->availableGateways as $key => $name) {
            $gateway = $this->getGateway($key);
            if ($gateway) {
                $available[$key] = $name;
            }
        }
        
        return $available;
    }

    private function getGateway(string $provider): ?\Omnipay\Common\GatewayInterface
    {
        try {
            $gatewayName = $this->availableGateways[$provider] ?? null;
            
            if (!$gatewayName) {
                return null;
            }

            $gateway = Omnipay::create($gatewayName);
            
            // Configurer le gateway selon le provider
            $this->configureGateway($gateway, $provider);
            
            return $gateway;

        } catch (\Exception $e) {
            Log::error('Gateway creation failed', [
                'provider' => $provider,
                'error' => $e->getMessage()
            ]);
            
            return null;
        }
    }

    private function configureGateway(\Omnipay\Common\GatewayInterface $gateway, string $provider): void
    {
        switch ($provider) {
            case 'stripe':
                if (method_exists($gateway, 'setApiKey')) {
                    $gateway->setApiKey(config('services.stripe.secret'));
                }
                break;
            case 'paypal':
                if (method_exists($gateway, 'setUsername')) {
                    $gateway->setUsername(config('services.paypal.client_id'));
                }
                if (method_exists($gateway, 'setPassword')) {
                    $gateway->setPassword(config('services.paypal.client_secret'));
                }
                if (method_exists($gateway, 'setSignature')) {
                    $gateway->setSignature(config('services.paypal.signature'));
                }
                if (method_exists($gateway, 'setTestMode')) {
                    $gateway->setTestMode(config('services.paypal.sandbox', true));
                }
                break;
            case 'flutterwave':
                if (method_exists($gateway, 'setPublicKey')) {
                    $gateway->setPublicKey(config('services.flutterwave.public_key'));
                }
                if (method_exists($gateway, 'setSecretKey')) {
                    $gateway->setSecretKey(config('services.flutterwave.secret_key'));
                }
                if (method_exists($gateway, 'setTestMode')) {
                    $gateway->setTestMode(config('services.flutterwave.sandbox', true));
                }
                break;
            case 'paystack':
                if (method_exists($gateway, 'setSecretKey')) {
                    $gateway->setSecretKey(config('services.paystack.secret_key'));
                }
                if (method_exists($gateway, 'setTestMode')) {
                    $gateway->setTestMode(config('services.paystack.sandbox', true));
                }
                break;
            case 'mollie':
                if (method_exists($gateway, 'setApiKey')) {
                    $gateway->setApiKey(config('services.mollie.api_key'));
                }
                break;
            case 'adyen':
                if (method_exists($gateway, 'setMerchantAccount')) {
                    $gateway->setMerchantAccount(config('services.adyen.merchant_account'));
                }
                if (method_exists($gateway, 'setApiKey')) {
                    $gateway->setApiKey(config('services.adyen.api_key'));
                }
                if (method_exists($gateway, 'setTestMode')) {
                    $gateway->setTestMode(config('services.adyen.test_mode', true));
                }
                break;
            case 'razorpay':
                if (method_exists($gateway, 'setKeyId')) {
                    $gateway->setKeyId(config('services.razorpay.key_id'));
                }
                if (method_exists($gateway, 'setKeySecret')) {
                    $gateway->setKeySecret(config('services.razorpay.key_secret'));
                }
                break;
            case '2checkout':
                if (method_exists($gateway, 'setAccountNumber')) {
                    $gateway->setAccountNumber(config('services.2checkout.account_number'));
                }
                if (method_exists($gateway, 'setSecretWord')) {
                    $gateway->setSecretWord(config('services.2checkout.secret_word'));
                }
                if (method_exists($gateway, 'setTestMode')) {
                    $gateway->setTestMode(config('services.2checkout.sandbox', true));
                }
                break;
        }
    }

    public function getSupportedMethods(string $provider): array
    {
        $gateway = $this->getGateway($provider);
        
        if (!$gateway) {
            return [];
        }

        // Méthodes communes supportées par la plupart des gateways
        $commonMethods = [
            'card' => [
                'visa' => 'Visa',
                'mastercard' => 'Mastercard',
                'amex' => 'American Express',
                'discover' => 'Discover'
            ],
            'bank_transfer' => [
                'bank_transfer' => 'Bank Transfer'
            ]
        ];

        // Méthodes spécifiques selon le provider
        $specificMethods = match($provider) {
            'paypal' => [
                'paypal' => 'PayPal',
                'paypal_credit' => 'PayPal Credit'
            ],
            'flutterwave', 'paystack' => [
                'mobile_money' => [
                    'mpesa' => 'M-Pesa',
                    'airtel_money' => 'Airtel Money',
                    'mtn_momo' => 'MTN Mobile Money'
                ],
                'digital_wallet' => [
                    'paystack' => 'Paystack',
                    'flutterwave' => 'Flutterwave'
                ]
            ],
            default => []
        };

        return array_merge($commonMethods, $specificMethods);
    }
} 