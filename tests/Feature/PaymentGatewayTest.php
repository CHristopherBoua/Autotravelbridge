<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Agency;
use App\Models\Booking;
use App\Services\Payment\PaymentManager;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PaymentGatewayTest extends TestCase
{
    use RefreshDatabase;

    private PaymentManager $paymentManager;

    protected function setUp(): void
    {
        parent::setUp();
        $this->paymentManager = new PaymentManager();
    }

    public function test_can_get_available_payment_gateways()
    {
        $gateways = $this->paymentManager->getAvailableGateways();

        $this->assertIsArray($gateways);
        $this->assertArrayHasKey('stripe', $gateways);
        $this->assertArrayHasKey('paypal', $gateways);
        $this->assertArrayHasKey('flutterwave', $gateways);
        $this->assertArrayHasKey('paystack', $gateways);
    }

    public function test_can_get_payment_methods_by_region()
    {
        // Test pour l'Afrique
        $africaMethods = $this->paymentManager->getPaymentMethodsByRegion('africa');
        $this->assertArrayHasKey('mobile_money', $africaMethods);
        $this->assertArrayHasKey('card', $africaMethods);
        $this->assertArrayHasKey('bank_transfer', $africaMethods);
        $this->assertArrayHasKey('digital_wallet', $africaMethods);

        // Test pour l'Europe
        $europeMethods = $this->paymentManager->getPaymentMethodsByRegion('europe');
        $this->assertArrayHasKey('card', $europeMethods);
        $this->assertArrayHasKey('digital_wallet', $europeMethods);
        $this->assertArrayHasKey('bank_transfer', $europeMethods);
        $this->assertArrayHasKey('buy_now_pay_later', $europeMethods);

        // Test pour l'Asie
        $asiaMethods = $this->paymentManager->getPaymentMethodsByRegion('asia');
        $this->assertArrayHasKey('card', $asiaMethods);
        $this->assertArrayHasKey('digital_wallet', $asiaMethods);
        $this->assertArrayHasKey('bank_transfer', $asiaMethods);
    }

    public function test_can_get_all_payment_methods()
    {
        $methods = $this->paymentManager->getAllPaymentMethods();

        $this->assertIsArray($methods);
        $this->assertNotEmpty($methods);
    }

    public function test_stripe_gateway_supports_expected_methods()
    {
        $stripeGateway = $this->paymentManager->getGateway('stripe');
        
        if ($stripeGateway && $stripeGateway->isAvailable()) {
            $methods = $stripeGateway->getSupportedMethods();
            
            $this->assertArrayHasKey('card', $methods);
            $this->assertArrayHasKey('digital_wallet', $methods);
            $this->assertArrayHasKey('bank_transfer', $methods);
            $this->assertArrayHasKey('buy_now_pay_later', $methods);
            
            // Vérifier les cartes spécifiques
            $this->assertArrayHasKey('visa', $methods['card']);
            $this->assertArrayHasKey('mastercard', $methods['card']);
            $this->assertArrayHasKey('amex', $methods['card']);
        }
    }

    public function test_paypal_gateway_supports_expected_methods()
    {
        $paypalGateway = $this->paymentManager->getGateway('paypal');
        
        if ($paypalGateway && $paypalGateway->isAvailable()) {
            $methods = $paypalGateway->getSupportedMethods();
            
            $this->assertArrayHasKey('paypal', $methods);
            $this->assertArrayHasKey('card', $methods);
            $this->assertArrayHasKey('bank_transfer', $methods);
        }
    }

    public function test_flutterwave_gateway_supports_expected_methods()
    {
        $flutterwaveGateway = $this->paymentManager->getGateway('flutterwave');
        
        if ($flutterwaveGateway && $flutterwaveGateway->isAvailable()) {
            $methods = $flutterwaveGateway->getSupportedMethods();
            
            $this->assertArrayHasKey('card', $methods);
            $this->assertArrayHasKey('mobile_money', $methods);
            $this->assertArrayHasKey('bank_transfer', $methods);
            $this->assertArrayHasKey('digital_wallet', $methods);
            
            // Vérifier les méthodes de mobile money spécifiques à l'Afrique
            $this->assertArrayHasKey('mpesa', $methods['mobile_money']);
            $this->assertArrayHasKey('airtel_money', $methods['mobile_money']);
            $this->assertArrayHasKey('mtn_momo', $methods['mobile_money']);
        }
    }

    public function test_paystack_gateway_supports_expected_methods()
    {
        $paystackGateway = $this->paymentManager->getGateway('paystack');
        
        if ($paystackGateway && $paystackGateway->isAvailable()) {
            $methods = $paystackGateway->getSupportedMethods();
            
            $this->assertArrayHasKey('card', $methods);
            $this->assertArrayHasKey('mobile_money', $methods);
            $this->assertArrayHasKey('bank_transfer', $methods);
            $this->assertArrayHasKey('digital_wallet', $methods);
        }
    }

    public function test_payment_methods_include_all_requested_methods()
    {
        $allMethods = $this->paymentManager->getAllPaymentMethods();
        
        // Vérifier que toutes les méthodes demandées sont présentes
        $expectedMethods = [
            'visa', 'mastercard', 'amex', 'unionpay', 'googlepay', 'applepay', 
            'amazonpay', 'alypay', 'paypal', 'paystack', 'mpesa', 'airtel_money',
            'mtn_momo', 'vodafone_cash', 'bank_transfer', 'ussd', 'qr_code'
        ];

        $availableMethods = [];
        foreach ($allMethods as $category => $methods) {
            foreach ($methods as $key => $name) {
                $availableMethods[] = $key;
            }
        }

        foreach ($expectedMethods as $method) {
            $this->assertContains($method, $availableMethods, "La méthode de paiement {$method} n'est pas disponible");
        }
    }

    public function test_africa_region_has_mobile_money_methods()
    {
        $africaMethods = $this->paymentManager->getPaymentMethodsByRegion('africa');
        
        $this->assertArrayHasKey('mobile_money', $africaMethods);
        
        $mobileMoneyMethods = $africaMethods['mobile_money'];
        $this->assertArrayHasKey('mpesa', $mobileMoneyMethods);
        $this->assertArrayHasKey('airtel_money', $mobileMoneyMethods);
        $this->assertArrayHasKey('mtn_momo', $mobileMoneyMethods);
        $this->assertArrayHasKey('vodafone_cash', $mobileMoneyMethods);
        $this->assertArrayHasKey('orange_money', $mobileMoneyMethods);
        $this->assertArrayHasKey('moov_money', $mobileMoneyMethods);
    }

    public function test_europe_region_has_digital_wallets()
    {
        $europeMethods = $this->paymentManager->getPaymentMethodsByRegion('europe');
        
        $this->assertArrayHasKey('digital_wallet', $europeMethods);
        
        $digitalWalletMethods = $europeMethods['digital_wallet'];
        $this->assertArrayHasKey('googlepay', $digitalWalletMethods);
        $this->assertArrayHasKey('applepay', $digitalWalletMethods);
        $this->assertArrayHasKey('amazonpay', $digitalWalletMethods);
    }

    public function test_asia_region_has_local_payment_methods()
    {
        $asiaMethods = $this->paymentManager->getPaymentMethodsByRegion('asia');
        
        $this->assertArrayHasKey('digital_wallet', $asiaMethods);
        
        $digitalWalletMethods = $asiaMethods['digital_wallet'];
        $this->assertArrayHasKey('alipay', $digitalWalletMethods);
        $this->assertArrayHasKey('wechat_pay', $digitalWalletMethods);
        $this->assertArrayHasKey('paytm', $digitalWalletMethods);
        $this->assertArrayHasKey('grabpay', $digitalWalletMethods);
    }

    public function test_gateway_names_are_correct()
    {
        $gateways = $this->paymentManager->getAvailableGateways();
        
        if (isset($gateways['stripe'])) {
            $this->assertEquals('Stripe', $gateways['stripe']['name']);
        }
        
        if (isset($gateways['paypal'])) {
            $this->assertEquals('PayPal', $gateways['paypal']['name']);
        }
        
        if (isset($gateways['flutterwave'])) {
            $this->assertEquals('Flutterwave', $gateways['flutterwave']['name']);
        }
        
        if (isset($gateways['paystack'])) {
            $this->assertEquals('Paystack', $gateways['paystack']['name']);
        }
    }

    public function test_gateway_icons_are_defined()
    {
        $gateways = $this->paymentManager->getAvailableGateways();
        
        foreach ($gateways as $gateway) {
            $this->assertNotEmpty($gateway['icon']);
            $this->assertStringEndsWith('.svg', $gateway['icon']);
        }
    }

    public function test_payment_methods_are_properly_categorized()
    {
        $allMethods = $this->paymentManager->getAllPaymentMethods();
        
        $expectedCategories = [
            'card', 'digital_wallet', 'mobile_money', 'bank_transfer', 
            'buy_now_pay_later', 'paypal'
        ];

        foreach ($expectedCategories as $category) {
            if (isset($allMethods[$category])) {
                $this->assertIsArray($allMethods[$category]);
                $this->assertNotEmpty($allMethods[$category]);
            }
        }
    }

    public function test_region_specific_methods_are_appropriate()
    {
        // Test que l'Afrique a des méthodes de mobile money
        $africaMethods = $this->paymentManager->getPaymentMethodsByRegion('africa');
        $this->assertArrayHasKey('mobile_money', $africaMethods);
        
        // Test que l'Europe a des méthodes de paiement différé
        $europeMethods = $this->paymentManager->getPaymentMethodsByRegion('europe');
        $this->assertArrayHasKey('buy_now_pay_later', $europeMethods);
        
        // Test que l'Asie a des portefeuilles digitaux locaux
        $asiaMethods = $this->paymentManager->getPaymentMethodsByRegion('asia');
        $this->assertArrayHasKey('digital_wallet', $asiaMethods);
        $this->assertArrayHasKey('alipay', $asiaMethods['digital_wallet']);
        $this->assertArrayHasKey('wechat_pay', $asiaMethods['digital_wallet']);
    }
} 