<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // Configuration Stripe
    'stripe' => [
        'secret' => env('STRIPE_SECRET'),
        'publishable' => env('STRIPE_PUBLISHABLE'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
    ],

    // Configuration PayPal
    'paypal' => [
        'client_id' => env('PAYPAL_CLIENT_ID'),
        'client_secret' => env('PAYPAL_CLIENT_SECRET'),
        'base_url' => env('PAYPAL_BASE_URL', 'https://api-m.sandbox.paypal.com'),
        'webhook_secret' => env('PAYPAL_WEBHOOK_SECRET'),
    ],

    // Configuration Flutterwave
    'flutterwave' => [
        'secret_key' => env('FLUTTERWAVE_SECRET_KEY'),
        'public_key' => env('FLUTTERWAVE_PUBLIC_KEY'),
        'base_url' => env('FLUTTERWAVE_BASE_URL', 'https://api.flutterwave.com/v3'),
        'webhook_secret' => env('FLUTTERWAVE_WEBHOOK_SECRET'),
    ],

    // Configuration Paystack
    'paystack' => [
        'secret_key' => env('PAYSTACK_SECRET_KEY'),
        'public_key' => env('PAYSTACK_PUBLIC_KEY'),
        'base_url' => env('PAYSTACK_BASE_URL', 'https://api.paystack.co'),
        'webhook_secret' => env('PAYSTACK_WEBHOOK_SECRET'),
    ],

    // Configuration OmniPay
    'omnipay' => [
        'default_gateway' => env('OMNIPAY_DEFAULT_GATEWAY', 'stripe'),
    ],

    // Configuration Braintree
    'braintree' => [
        'merchant_id' => env('BRAINTREE_MERCHANT_ID'),
        'public_key' => env('BRAINTREE_PUBLIC_KEY'),
        'private_key' => env('BRAINTREE_PRIVATE_KEY'),
        'environment' => env('BRAINTREE_ENVIRONMENT', 'sandbox'),
    ],

    // Configuration Adyen
    'adyen' => [
        'merchant_account' => env('ADYEN_MERCHANT_ACCOUNT'),
        'api_key' => env('ADYEN_API_KEY'),
        'base_url' => env('ADYEN_BASE_URL', 'https://checkout-test.adyen.com'),
        'webhook_secret' => env('ADYEN_WEBHOOK_SECRET'),
    ],

    // Configuration 2Checkout
    '2checkout' => [
        'account_number' => env('2CHECKOUT_ACCOUNT_NUMBER'),
        'secret_key' => env('2CHECKOUT_SECRET_KEY'),
        'publishable_key' => env('2CHECKOUT_PUBLISHABLE_KEY'),
        'environment' => env('2CHECKOUT_ENVIRONMENT', 'sandbox'),
    ],

    // Configuration Authorize.net
    'authorizenet' => [
        'login_id' => env('AUTHORIZENET_LOGIN_ID'),
        'transaction_key' => env('AUTHORIZENET_TRANSACTION_KEY'),
        'environment' => env('AUTHORIZENET_ENVIRONMENT', 'sandbox'),
    ],

    // Configuration Eway
    'eway' => [
        'customer_id' => env('EWAY_CUSTOMER_ID'),
        'username' => env('EWAY_USERNAME'),
        'password' => env('EWAY_PASSWORD'),
        'environment' => env('EWAY_ENVIRONMENT', 'sandbox'),
    ],

    // Configuration SecurePay
    'securepay' => [
        'merchant_id' => env('SECUREPAY_MERCHANT_ID'),
        'password' => env('SECUREPAY_PASSWORD'),
        'environment' => env('SECUREPAY_ENVIRONMENT', 'test'),
    ],

    // Configuration Worldpay
    'worldpay' => [
        'merchant_id' => env('WORLDPAY_MERCHANT_ID'),
        'service_key' => env('WORLDPAY_SERVICE_KEY'),
        'environment' => env('WORLDPAY_ENVIRONMENT', 'test'),
    ],

    // Configuration SagePay
    'sagepay' => [
        'vendor_name' => env('SAGEPAY_VENDOR_NAME'),
        'encryption_key' => env('SAGEPAY_ENCRYPTION_KEY'),
        'environment' => env('SAGEPAY_ENVIRONMENT', 'test'),
    ],

    // Configuration Realex
    'realex' => [
        'merchant_id' => env('REALEX_MERCHANT_ID'),
        'shared_secret' => env('REALEX_SHARED_SECRET'),
        'environment' => env('REALEX_ENVIRONMENT', 'test'),
    ],

    // Configuration CyberSource
    'cybersource' => [
        'merchant_id' => env('CYBERSOURCE_MERCHANT_ID'),
        'transaction_key' => env('CYBERSOURCE_TRANSACTION_KEY'),
        'environment' => env('CYBERSOURCE_ENVIRONMENT', 'test'),
    ],

    // Configuration Checkout.com
    'checkout' => [
        'secret_key' => env('CHECKOUT_SECRET_KEY'),
        'public_key' => env('CHECKOUT_PUBLIC_KEY'),
        'environment' => env('CHECKOUT_ENVIRONMENT', 'sandbox'),
    ],

    // Configuration MercadoPago
    'mercadopago' => [
        'access_token' => env('MERCADOPAGO_ACCESS_TOKEN'),
        'public_key' => env('MERCADOPAGO_PUBLIC_KEY'),
        'environment' => env('MERCADOPAGO_ENVIRONMENT', 'sandbox'),
    ],

    // Configuration Razorpay
    'razorpay' => [
        'key_id' => env('RAZORPAY_KEY_ID'),
        'key_secret' => env('RAZORPAY_KEY_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
    ],

    // Configuration Instamojo
    'instamojo' => [
        'api_key' => env('INSTAMOJO_API_KEY'),
        'auth_token' => env('INSTAMOJO_AUTH_TOKEN'),
        'environment' => env('INSTAMOJO_ENVIRONMENT', 'test'),
    ],

    // Configuration Paytm
    'paytm' => [
        'merchant_id' => env('PAYTM_MERCHANT_ID'),
        'merchant_key' => env('PAYTM_MERCHANT_KEY'),
        'environment' => env('PAYTM_ENVIRONMENT', 'test'),
    ],

    // Configuration PhonePe
    'phonepe' => [
        'merchant_id' => env('PHONEPE_MERCHANT_ID'),
        'salt_key' => env('PHONEPE_SALT_KEY'),
        'salt_index' => env('PHONEPE_SALT_INDEX'),
        'environment' => env('PHONEPE_ENVIRONMENT', 'test'),
    ],

    // Configuration UPI
    'upi' => [
        'merchant_id' => env('UPI_MERCHANT_ID'),
        'merchant_key' => env('UPI_MERCHANT_KEY'),
        'environment' => env('UPI_ENVIRONMENT', 'test'),
    ],

    // Configuration NetBanking
    'netbanking' => [
        'merchant_id' => env('NETBANKING_MERCHANT_ID'),
        'merchant_key' => env('NETBANKING_MERCHANT_KEY'),
        'environment' => env('NETBANKING_ENVIRONMENT', 'test'),
    ],

    // Configuration Wallet
    'wallet' => [
        'merchant_id' => env('WALLET_MERCHANT_ID'),
        'merchant_key' => env('WALLET_MERCHANT_KEY'),
        'environment' => env('WALLET_ENVIRONMENT', 'test'),
    ],

    // Configuration Crypto
    'crypto' => [
        'api_key' => env('CRYPTO_API_KEY'),
        'secret_key' => env('CRYPTO_SECRET_KEY'),
        'environment' => env('CRYPTO_ENVIRONMENT', 'test'),
    ],

    // Configuration GDS Sabre
    'sabre' => [
        'api_key' => env('SABRE_API_KEY'),
        'secret' => env('SABRE_SECRET'),
        'base_url' => env('SABRE_BASE_URL', 'https://api.sabre.com'),
        'environment' => env('SABRE_ENVIRONMENT', 'test'), // test ou production
    ],

    // Configuration GDS Amadeus
    'amadeus' => [
        'api_key' => env('AMADEUS_API_KEY'),
        'secret' => env('AMADEUS_SECRET'),
        'base_url' => env('AMADEUS_BASE_URL', 'https://test.api.amadeus.com'),
        'environment' => env('AMADEUS_ENVIRONMENT', 'test'), // test ou production
    ],

    // Configuration GDS Galileo
    'galileo' => [
        'api_key' => env('GALILEO_API_KEY'),
        'secret' => env('GALILEO_SECRET'),
        'base_url' => env('GALILEO_BASE_URL'),
        'environment' => env('GALILEO_ENVIRONMENT', 'test'),
    ],

    // Configuration IATA/BSP
    'iata' => [
        'account_number' => env('IATA_ACCOUNT_NUMBER'),
        'bsp_number' => env('IATA_BSP_NUMBER'),
        'virtual_card_number' => env('IATA_VIRTUAL_CARD_NUMBER'),
        'virtual_card_cvv' => env('IATA_VIRTUAL_CARD_CVV'),
        'virtual_card_expiry' => env('IATA_VIRTUAL_CARD_EXPIRY'),
    ],

];
