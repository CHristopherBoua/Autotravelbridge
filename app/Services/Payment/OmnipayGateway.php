<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Log;
use Omnipay\Omnipay;

class OmnipayGateway implements PaymentGatewayInterface
{
    private $gateway;
    private string $provider;
    private array $config;

    private static array $providerMap = [
        'stripe' => 'Stripe',
        'paypal' => 'PayPal_Rest',
        'mollie' => 'Mollie',
        'alipay' => 'Alipay_Aop',
        'unionpay' => 'UnionPay',
        '2checkout' => 'TwoCheckoutPlus',
        'braintree' => 'Braintree',
        'eway' => 'Eway_Rapid',
        'paymentexpress' => 'PaymentExpress_PxPost',
        'authorizenet' => 'AuthorizeNet_AIM',
        'ipay88' => 'Ipay88',
        'midtrans' => 'Midtrans',
        'eghl' => 'EGHL',
        'momocm' => 'MomoCm',
        'paystack' => 'Paystack',
        'flutterwave' => 'Flutterwave',
        'paytm' => 'Paytm',
        'razorpay' => 'Razorpay',
        'payfast' => 'PayFast',
        'paytm' => 'Paytm',
        'razorpay' => 'Razorpay',
        
        // Ajoutez ici d'autres providers installés
    ];

    public static function getAvailableProviders(): array
    {
        return array_keys(self::$providerMap);
    }

    public function __construct(string $provider)
    {
        $this->provider = $provider;
        $this->config = config("services.{$provider}", []);
        $this->gateway = Omnipay::create($this->getOmnipayDriver($provider));
        $this->setCredentials();
    }

    private function getOmnipayDriver(string $provider): string
    {
        if (isset(self::$providerMap[$provider])) {
            return self::$providerMap[$provider];
        }
        throw new \Exception("Provider non supporté ou non installé : $provider");
    }

    private function setCredentials(): void
    {
        // Mapping des setters pour chaque provider
        $setters = [
            'stripe' => [
                'secret' => 'setApiKey',
            ],
            'paypal' => [
                'client_id' => 'setClientId',
                'client_secret' => 'setSecret',
                'test_mode' => 'setTestMode',
            ],
            'mollie' => [
                'api_key' => 'setApiKey',
            ],
            'alipay' => [
                'app_id' => 'setAppId',
                'private_key' => 'setPrivateKey',
                'alipay_public_key' => 'setAlipayPublicKey',
                'test_mode' => 'setTestMode',
            ],
            'unionpay' => [
                'mer_id' => 'setMerId',
                'cert_path' => 'setCertPath',
                'cert_password' => 'setCertPassword',
            ],
            '2checkout' => [
                'account_number' => 'setAccountNumber',
                'private_key' => 'setPrivateKey',
                'test_mode' => 'setTestMode',
            ],
            'braintree' => [
                'merchant_id' => 'setMerchantId',
                'public_key' => 'setPublicKey',
                'private_key' => 'setPrivateKey',
                'test_mode' => 'setTestMode',
            ],
            'eway' => [
                'api_key' => 'setApiKey',
                'password' => 'setPassword',
            ],
            'paymentexpress' => [
                'username' => 'setUsername',
                'password' => 'setPassword',
            ],
            'authorizenet' => [
                'api_login_id' => 'setApiLoginId',
                'transaction_key' => 'setTransactionKey',
            ],
            'ipay88' => [
                'merchant_code' => 'setMerchantCode',
                'merchant_key' => 'setMerchantKey',
            ],
            'midtrans' => [
                'server_key' => 'setServerKey',
            ],
            'eghl' => [
                'merchant_id' => 'setMerchantId',
                'password' => 'setPassword',
            ],
            'momocm' => [
                'api_key' => 'setApiKey',
            ],
            'paystack' => [
                'secret_key' => 'setSecretKey',
            ],
            'flutterwave' => [
                'secret_key' => 'setSecretKey',
            ],
        ];

        if (isset($setters[$this->provider])) {
            foreach ($setters[$this->provider] as $configKey => $setter) {
                if (isset($this->config[$configKey]) && method_exists($this->gateway, $setter)) {
                    $this->gateway->{$setter}($this->config[$configKey]);
                }
            }
        } else {
            // Fallback générique : on tente de setter les credentials les plus courants
            foreach ($this->config as $key => $value) {
                $setter = 'set' . str_replace(' ', '', ucwords(str_replace(['_', '-'], ' ', $key)));
                if (method_exists($this->gateway, $setter)) {
                    $this->gateway->$setter($value);
                }
            }
        }
    }

    public function processPayment(array $paymentData): array
    {
        try {
            $params = [
                'amount' => $paymentData['amount'],
                'currency' => $paymentData['currency'] ?? 'EUR',
                'description' => $paymentData['description'] ?? 'Paiement AutoTravel Bridge',
            ];

            if ($this->provider === 'stripe') {
                $params['token'] = $paymentData['token'] ?? null;
            }
            if ($this->provider === 'paypal') {
                $params['returnUrl'] = $paymentData['return_url'] ?? url('/payment/success');
                $params['cancelUrl'] = $paymentData['cancel_url'] ?? url('/payment/cancel');
            }

            $response = $this->gateway->purchase($params)->send();

            $redirectUrl = method_exists($response, 'getRedirectUrl') ? $response->getRedirectUrl() : null;

            if ($response->isSuccessful()) {
                return [
                    'success' => true,
                    'transaction_id' => $response->getTransactionReference(),
                    'status' => 'completed',
                    'response' => $response->getData(),
                    'payment_url' => $redirectUrl,
                ];
            } elseif ($response->isRedirect()) {
                return [
                    'success' => true,
                    'transaction_id' => null,
                    'status' => 'redirect',
                    'payment_url' => $redirectUrl,
                    'response' => $response->getData(),
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response->getMessage(),
                    'transaction_id' => null,
                    'payment_url' => $redirectUrl,
                    'response' => $response->getData(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('Omnipay payment failed', [
                'provider' => $this->provider,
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
            $params = [
                'transactionReference' => $transactionId,
                'amount' => $amount,
            ];
            $response = $this->gateway->refund($params)->send();
            if ($response->isSuccessful()) {
                return [
                    'success' => true,
                    'refund_id' => $response->getTransactionReference(),
                    'status' => 'completed',
                    'response' => $response->getData(),
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response->getMessage(),
                    'response' => $response->getData(),
                ];
            }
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
            $params = [
                'transactionReference' => $transactionId,
            ];
            $response = $this->gateway->fetchTransaction($params)->send();
            if ($response->isSuccessful()) {
                return [
                    'success' => true,
                    'status' => $response->getData()['state'] ?? 'completed',
                    'amount' => $response->getData()['amount']['total'] ?? null,
                    'currency' => $response->getData()['amount']['currency'] ?? null,
                    'response' => $response->getData(),
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response->getMessage(),
                    'response' => $response->getData(),
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function getSupportedMethods(): array
    {
        if ($this->provider === 'stripe') {
            return [
                'card' => [
                    'visa' => 'Visa',
                    'mastercard' => 'Mastercard',
                    'amex' => 'American Express',
                    'discover' => 'Discover',
                    'jcb' => 'JCB',
                    'unionpay' => 'UnionPay'
                ]
            ];
        }
        if ($this->provider === 'paypal') {
            return [
                'paypal' => [
                    'paypal' => 'PayPal',
                    'paypal_credit' => 'PayPal Credit'
                ],
                'card' => [
                    'visa' => 'Visa',
                    'mastercard' => 'Mastercard',
                    'amex' => 'American Express',
                    'discover' => 'Discover'
                ]
            ];
        }
        return [];
    }

    public function isAvailable(): bool
    {
        if ($this->provider === 'stripe') {
            return !empty($this->config['secret']);
        }
        if ($this->provider === 'paypal') {
            return !empty($this->config['client_id']) && !empty($this->config['client_secret']);
        }
        return false;
    }

    public function getName(): string
    {
        return $this->provider === 'stripe' ? 'Stripe (Omnipay)' : 'PayPal (Omnipay)';
    }

    public function getIcon(): string
    {
        return $this->provider === 'stripe' ? 'stripe-icon.svg' : 'paypal-icon.svg';
    }
} 