# Passerelles de Paiement - AutoTravel Bridge

## Vue d'ensemble

AutoTravel Bridge supporte une large gamme de passerelles de paiement pour répondre aux besoins des agences de voyage dans différentes régions du monde, particulièrement en Afrique.

## Passerelles Supportées

### 1. Stripe
**Régions :** Mondial
**Méthodes de paiement :**
- Cartes : Visa, Mastercard, American Express, Discover, JCB, UnionPay
- Portefeuilles digitaux : Google Pay, Apple Pay, Amazon Pay
- Virements bancaires : SEPA Direct Debit, ACH Direct Debit
- Paiement différé : Klarna, Afterpay

**Configuration :**
```env
STRIPE_SECRET=sk_test_...
STRIPE_PUBLISHABLE=pk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...
```

### 2. PayPal
**Régions :** Mondial
**Méthodes de paiement :**
- PayPal
- PayPal Credit
- Cartes : Visa, Mastercard, American Express, Discover
- Virement bancaire

**Configuration :**
```env
PAYPAL_CLIENT_ID=your_paypal_client_id
PAYPAL_CLIENT_SECRET=your_paypal_client_secret
PAYPAL_BASE_URL=https://api-m.sandbox.paypal.com
PAYPAL_WEBHOOK_SECRET=your_paypal_webhook_secret
```

### 3. Flutterwave
**Régions :** Afrique
**Méthodes de paiement :**
- Cartes : Visa, Mastercard, Verve, American Express
- Mobile Money : M-Pesa (Kenya), Airtel Money, MTN Mobile Money, Vodafone Cash
- Virements bancaires : Bank Transfer, USSD, QR Code
- Portefeuilles digitaux : Paystack, Flutterwave, AlyPay

**Configuration :**
```env
FLUTTERWAVE_SECRET_KEY=FLWSECK_TEST_...
FLUTTERWAVE_PUBLIC_KEY=FLWPUBK_TEST_...
FLUTTERWAVE_BASE_URL=https://api.flutterwave.com/v3
FLUTTERWAVE_WEBHOOK_SECRET=your_flutterwave_webhook_secret
```

### 4. Paystack
**Régions :** Afrique (Nigeria, Ghana, Kenya, etc.)
**Méthodes de paiement :**
- Cartes : Visa, Mastercard, Verve, American Express
- Mobile Money : M-Pesa (Kenya), Airtel Money, MTN Mobile Money, Vodafone Cash
- Virements bancaires : Bank Transfer, USSD, QR Code
- Portefeuilles digitaux : Paystack, Flutterwave

**Configuration :**
```env
PAYSTACK_SECRET_KEY=sk_test_...
PAYSTACK_PUBLIC_KEY=pk_test_...
PAYSTACK_BASE_URL=https://api.paystack.co
PAYSTACK_WEBHOOK_SECRET=your_paystack_webhook_secret
```

## Méthodes de Paiement par Région

### Afrique
```json
{
  "mobile_money": {
    "mpesa": "M-Pesa (Kenya)",
    "airtel_money": "Airtel Money",
    "mtn_momo": "MTN Mobile Money",
    "vodafone_cash": "Vodafone Cash",
    "orange_money": "Orange Money",
    "moov_money": "Moov Money"
  },
  "card": {
    "visa": "Visa",
    "mastercard": "Mastercard",
    "verve": "Verve",
    "amex": "American Express"
  },
  "bank_transfer": {
    "bank_transfer": "Bank Transfer",
    "ussd": "USSD",
    "qr_code": "QR Code"
  },
  "digital_wallet": {
    "paystack": "Paystack",
    "flutterwave": "Flutterwave",
    "alypay": "AlyPay"
  }
}
```

### Europe
```json
{
  "card": {
    "visa": "Visa",
    "mastercard": "Mastercard",
    "amex": "American Express",
    "unionpay": "UnionPay"
  },
  "digital_wallet": {
    "googlepay": "Google Pay",
    "applepay": "Apple Pay",
    "amazonpay": "Amazon Pay"
  },
  "bank_transfer": {
    "sepa": "SEPA Direct Debit",
    "bank_transfer": "Bank Transfer"
  },
  "buy_now_pay_later": {
    "klarna": "Klarna",
    "afterpay": "Afterpay"
  }
}
```

### Asie
```json
{
  "card": {
    "visa": "Visa",
    "mastercard": "Mastercard",
    "amex": "American Express",
    "unionpay": "UnionPay",
    "jcb": "JCB"
  },
  "digital_wallet": {
    "alipay": "Alipay",
    "wechat_pay": "WeChat Pay",
    "paytm": "Paytm",
    "grabpay": "GrabPay"
  },
  "bank_transfer": {
    "bank_transfer": "Bank Transfer",
    "upi": "UPI (India)"
  }
}
```

## API Endpoints

### Récupérer les méthodes de paiement
```http
GET /api/v1/payment/methods?region=africa
```

### Traiter un paiement
```http
POST /api/v1/payment/process
Content-Type: application/json

{
  "booking_reference": "BK123456789",
  "payment_method": "card",
  "payment_provider": "stripe",
  "currency": "EUR",
  "payment_method_id": "pm_123456789",
  "return_url": "https://example.com/success",
  "cancel_url": "https://example.com/cancel",
  "metadata": {
    "customer_id": "12345"
  }
}
```

### Vérifier un paiement
```http
POST /api/v1/payment/verify
Content-Type: application/json

{
  "transaction_id": "txn_123456789",
  "provider": "stripe"
}
```

### Rembourser un paiement
```http
POST /api/v1/payment/refund
Content-Type: application/json

{
  "transaction_id": "txn_123456789",
  "provider": "stripe",
  "amount": 100.00,
  "reason": "Customer request"
}
```

### Statut de paiement
```http
GET /api/v1/payment/status/BK123456789
```

## Webhooks

### Configuration des webhooks
Chaque passerelle nécessite une URL de webhook pour recevoir les notifications de paiement :

- **Stripe :** `https://yourdomain.com/api/v1/webhooks/payment/stripe`
- **PayPal :** `https://yourdomain.com/api/v1/webhooks/payment/paypal`
- **Flutterwave :** `https://yourdomain.com/api/v1/webhooks/payment/flutterwave`
- **Paystack :** `https://yourdomain.com/api/v1/webhooks/payment/paystack`

### Exemple de webhook Stripe
```json
{
  "type": "payment_intent.succeeded",
  "data": {
    "object": {
      "id": "pi_123456789",
      "amount": 10000,
      "currency": "eur",
      "metadata": {
        "booking_id": "123",
        "booking_reference": "BK123456789"
      }
    }
  }
}
```

## Split Automatique des Paiements

Le système effectue automatiquement le split des paiements :

1. **Commission de la plateforme** : Retenue automatiquement
2. **Montant net** : Transféré vers IATA/BSP pour l'émission des billets
3. **Commission de l'agence** : Transféré vers le compte de l'agence

### Exemple de split
```json
{
  "total_amount": 1000.00,
  "commission_amount": 50.00,
  "net_amount": 950.00,
  "split_details": {
    "platform_commission": 50.00,
    "iata_transfer": 950.00,
    "agency_commission": 50.00
  }
}
```

## Sécurité

### Chiffrement
- Toutes les communications avec les passerelles utilisent HTTPS
- Les clés sensibles sont stockées dans les variables d'environnement
- Validation stricte des webhooks avec signatures

### Conformité
- PCI DSS pour le traitement des cartes
- GDPR pour la protection des données
- Conformité locale selon les régions

## Monitoring et Logs

### Logs de paiement
Tous les événements de paiement sont loggés avec :
- ID de transaction
- Montant et devise
- Méthode de paiement
- Statut
- Erreurs éventuelles

### Alertes
- Échecs de paiement
- Webhooks manqués
- Erreurs de split
- Suspensions de compte

## Tests

### Environnements de test
Chaque passerelle propose un environnement de test :
- **Stripe :** Mode test avec cartes de test
- **PayPal :** Sandbox
- **Flutterwave :** Mode test
- **Paystack :** Mode test

### Cartes de test
```json
{
  "stripe": {
    "success": "4242424242424242",
    "decline": "4000000000000002",
    "insufficient_funds": "4000000000009995"
  },
  "paypal": {
    "sandbox_accounts": "sb-xxx@business.example.com"
  }
}
```

## Support et Maintenance

### Documentation des passerelles
- [Stripe Documentation](https://stripe.com/docs)
- [PayPal Developer](https://developer.paypal.com)
- [Flutterwave API](https://developer.flutterwave.com)
- [Paystack API](https://paystack.com/docs)

### Support technique
- Monitoring 24/7 des passerelles
- Alertes automatiques en cas de problème
- Support multilingue
- Documentation détaillée pour chaque région 

# Documentation des Passerelles de Paiement - AutoTravel Bridge

## Vue d'ensemble

Le système de paiement d'AutoTravel Bridge utilise une architecture modulaire permettant l'intégration dynamique de multiples passerelles de paiement via Omnipay et des implémentations personnalisées.

## Architecture

### Classes principales

- **`PaymentManager`** : Gestionnaire central des paiements
- **`OmnipayGateway`** : Wrapper unifié pour toutes les passerelles Omnipay
- **`PaymentGatewayInterface`** : Interface commune pour toutes les passerelles

### Passerelles supportées

#### Passerelles Omnipay (Dynamiques)
- Stripe
- PayPal
- Mollie
- Alipay
- UnionPay
- 2Checkout
- Braintree
- eWAY
- PaymentExpress
- Authorize.Net
- iPay88
- Midtrans
- EGHL
- MoMo CM

#### Passerelles personnalisées
- Flutterwave
- Paystack
- Cartes bancaires génériques
- Portefeuilles digitaux

## Utilisation

### 1. Traitement d'un paiement

```php
use App\Services\Payment\PaymentManager;
use App\Models\Booking;

$paymentManager = new PaymentManager();

$booking = Booking::find($bookingId);

$paymentData = [
    'provider' => 'stripe', // ou 'paypal', 'mollie', 'alipay', etc.
    'payment_method' => 'card',
    'currency' => 'EUR',
    'token' => 'tok_visa', // Pour Stripe
    'return_url' => 'https://votre-site.com/payment/success',
    'cancel_url' => 'https://votre-site.com/payment/cancel',
    'metadata' => [
        'customer_id' => 123,
        'booking_type' => 'flight'
    ]
];

$result = $paymentManager->processPayment($booking, $paymentData);

if ($result['success']) {
    echo "Paiement traité avec succès";
    echo "Transaction ID: " . $result['transaction_id'];
    echo "Payment URL: " . $result['payment_url'];
} else {
    echo "Erreur: " . $result['error'];
}
```

### 2. Vérification du statut d'un paiement

```php
$transactionId = 'txn_123456789';
$provider = 'stripe';

$status = $paymentManager->verifyPayment($transactionId, $provider);

if ($status['success']) {
    echo "Statut: " . $status['status'];
    echo "Montant: " . $status['amount'];
} else {
    echo "Erreur: " . $status['error'];
}
```

### 3. Remboursement

```php
$transactionId = 'txn_123456789';
$amount = 100.00;
$provider = 'stripe';

$refund = $paymentManager->refundPayment($transactionId, $amount, $provider);

if ($refund['success']) {
    echo "Remboursement effectué";
    echo "Refund ID: " . $refund['refund_id'];
} else {
    echo "Erreur: " . $refund['error'];
}
```

### 4. Récupération des passerelles disponibles

```php
$availableGateways = $paymentManager->getAvailableGateways();

foreach ($availableGateways as $key => $gateway) {
    echo "Passerelle: " . $gateway['name'];
    echo "Méthodes supportées: " . json_encode($gateway['methods']);
}
```

### 5. Méthodes de paiement par région

```php
$methods = $paymentManager->getPaymentMethodsByRegion('africa');
// Retourne les méthodes adaptées à l'Afrique (mobile money, etc.)

$methods = $paymentManager->getPaymentMethodsByRegion('europe');
// Retourne les méthodes adaptées à l'Europe (SEPA, etc.)
```

## Configuration des passerelles

### Variables d'environnement requises

```env
# Stripe
STRIPE_SECRET=sk_test_...
STRIPE_PUBLISHABLE=pk_test_...

# PayPal
PAYPAL_CLIENT_ID=your_client_id
PAYPAL_CLIENT_SECRET=your_client_secret
PAYPAL_BASE_URL=https://api-m.sandbox.paypal.com

# Mollie
MOLLIE_API_KEY=test_...

# Alipay
ALIPAY_APP_ID=your_app_id
ALIPAY_PRIVATE_KEY=your_private_key
ALIPAY_PUBLIC_KEY=alipay_public_key

# 2Checkout
2CHECKOUT_ACCOUNT_NUMBER=your_account_number
2CHECKOUT_SECRET_KEY=your_secret_key

# Braintree
BRAINTREE_MERCHANT_ID=your_merchant_id
BRAINTREE_PUBLIC_KEY=your_public_key
BRAINTREE_PRIVATE_KEY=your_private_key

# Flutterwave
FLUTTERWAVE_SECRET_KEY=your_secret_key
FLUTTERWAVE_PUBLIC_KEY=your_public_key

# Paystack
PAYSTACK_SECRET_KEY=your_secret_key
PAYSTACK_PUBLIC_KEY=your_public_key
```

### Configuration dans `config/services.php`

```php
'stripe' => [
    'secret' => env('STRIPE_SECRET'),
    'publishable' => env('STRIPE_PUBLISHABLE'),
],

'paypal' => [
    'client_id' => env('PAYPAL_CLIENT_ID'),
    'client_secret' => env('PAYPAL_CLIENT_SECRET'),
    'base_url' => env('PAYPAL_BASE_URL', 'https://api-m.sandbox.paypal.com'),
],

'mollie' => [
    'api_key' => env('MOLLIE_API_KEY'),
],

'alipay' => [
    'app_id' => env('ALIPAY_APP_ID'),
    'private_key' => env('ALIPAY_PRIVATE_KEY'),
    'alipay_public_key' => env('ALIPAY_PUBLIC_KEY'),
    'test_mode' => env('ALIPAY_TEST_MODE', true),
],
```

## API REST

### Endpoint de paiement

```http
POST /api/payments/process
Content-Type: application/json

{
    "booking_reference": "BK123456",
    "payment_method": "card",
    "payment_provider": "stripe",
    "currency": "EUR",
    "payment_method_id": "pm_123456789",
    "return_url": "https://votre-site.com/success",
    "cancel_url": "https://votre-site.com/cancel",
    "metadata": {
        "customer_id": 123
    }
}
```

### Endpoint de vérification

```http
GET /api/payments/verify/{transaction_id}?provider=stripe
```

### Endpoint de remboursement

```http
POST /api/payments/refund
Content-Type: application/json

{
    "transaction_id": "txn_123456789",
    "amount": 100.00,
    "provider": "stripe"
}
```

### Endpoint des méthodes de paiement

```http
GET /api/payments/methods?region=africa
```

## Exemples d'utilisation par passerelle

### Stripe

```php
$paymentData = [
    'provider' => 'stripe',
    'payment_method' => 'card',
    'token' => 'tok_visa', // Token Stripe
    'currency' => 'EUR'
];
```

### PayPal

```php
$paymentData = [
    'provider' => 'paypal',
    'payment_method' => 'paypal',
    'return_url' => 'https://votre-site.com/success',
    'cancel_url' => 'https://votre-site.com/cancel',
    'currency' => 'EUR'
];
```

### Mollie

```php
$paymentData = [
    'provider' => 'mollie',
    'payment_method' => 'ideal', // ou 'creditcard', 'sofort', etc.
    'currency' => 'EUR'
];
```

### Alipay

```php
$paymentData = [
    'provider' => 'alipay',
    'payment_method' => 'alipay',
    'currency' => 'CNY'
];
```

### Mobile Money (Afrique)

```php
$paymentData = [
    'provider' => 'flutterwave',
    'payment_method' => 'mobile_money',
    'currency' => 'NGN',
    'phone_number' => '+2348012345678'
];
```

## Gestion des erreurs

### Types d'erreurs courantes

1. **Passerelle non disponible**
   ```php
   [
       'success' => false,
       'error' => 'Passerelle de paiement non disponible'
   ]
   ```

2. **Erreur de configuration**
   ```php
   [
       'success' => false,
       'error' => 'Configuration manquante pour la passerelle'
   ]
   ```

3. **Erreur de traitement**
   ```php
   [
       'success' => false,
       'error' => 'Transaction refusée par la banque',
       'transaction_id' => 'txn_123456789'
   ]
   ```

### Logs

Toutes les erreurs sont automatiquement loggées avec le contexte complet :

```php
Log::error('Payment processing failed', [
    'booking_id' => $booking->id,
    'provider' => $paymentData['provider'],
    'error' => $e->getMessage(),
    'payment_data' => $paymentData
]);
```

## Ajout d'une nouvelle passerelle

### 1. Passerelle Omnipay

1. Installer le package Omnipay :
   ```bash
   composer require omnipay/nom-de-la-passerelle
   ```

2. Ajouter le mapping dans `OmnipayGateway::$providerMap` :
   ```php
   'nouvelle_passerelle' => 'NomDuDriverOmnipay',
   ```

3. Ajouter la configuration dans `config/services.php` :
   ```php
   'nouvelle_passerelle' => [
       'api_key' => env('NOUVELLE_PASSERELLE_API_KEY'),
       // autres paramètres...
   ],
   ```

4. Ajouter les variables d'environnement :
   ```env
   NOUVELLE_PASSERELLE_API_KEY=your_api_key
   ```

### 2. Passerelle personnalisée

1. Créer une nouvelle classe implémentant `PaymentGatewayInterface`
2. Ajouter l'instance dans `PaymentManager::registerGateways()`

## Tests

### Test unitaire d'une passerelle

```php
use App\Services\Payment\OmnipayGateway;

public function test_stripe_payment()
{
    $gateway = new OmnipayGateway('stripe');
    
    $paymentData = [
        'amount' => 100.00,
        'currency' => 'EUR',
        'token' => 'tok_visa'
    ];
    
    $result = $gateway->processPayment($paymentData);
    
    $this->assertTrue($result['success']);
    $this->assertNotEmpty($result['transaction_id']);
}
```

### Test d'intégration

```php
use App\Services\Payment\PaymentManager;

public function test_payment_manager_integration()
{
    $paymentManager = new PaymentManager();
    
    $booking = Booking::factory()->create();
    
    $paymentData = [
        'provider' => 'stripe',
        'payment_method' => 'card',
        'token' => 'tok_visa'
    ];
    
    $result = $paymentManager->processPayment($booking, $paymentData);
    
    $this->assertTrue($result['success']);
    $this->assertDatabaseHas('payments', [
        'booking_id' => $booking->id,
        'status' => 'completed'
    ]);
}
```

## Bonnes pratiques

1. **Toujours vérifier la disponibilité** de la passerelle avant utilisation
2. **Gérer les erreurs** de manière appropriée
3. **Logger les transactions** importantes
4. **Utiliser les environnements de test** en développement
5. **Valider les données** avant traitement
6. **Implémenter la gestion des webhooks** pour les notifications asynchrones

## Support

Pour toute question ou problème :
- Consulter la documentation Omnipay : https://omnipay.thephpleague.com/
- Vérifier les logs Laravel : `storage/logs/laravel.log`
- Contacter l'équipe de développement 