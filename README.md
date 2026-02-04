# AutoTravel Bridge

**Passerelle intelligente de gestion des réservations aériennes pour agences de voyage**

## 🎯 Objectif

AutoTravel Bridge automatise l'émission des billets d'avion dès paiement client sur les plateformes d'agences de voyage, avec :
- Émission instantanée dans un GDS (Sabre, Amadeus, Galileo)
- Paiement fractionné automatique entre IATA/BSP et l'agence
- Reporting & suivi centralisé

## 🏗️ Architecture

```
[Client] → [Frontend Agence de voyage]
           |
           V
[AutoTravel Bridge - Middleware]
   |
   ├──> [API de paiement avec split intelligent]
   ├──> [GDS API - émission automatique]
   ├──> [Dashboard pour agence + reporting]
   └──> [Webhook/notifications pour le client]
```

## 🚀 Installation

### Prérequis
- PHP 8.1+
- Laravel 10+
- MySQL 8.0+
- Composer
- Node.js & NPM

### Installation

1. **Cloner le projet**
```bash
git clone https://github.com/votre-repo/autotravel-bridge.git
cd autotravel-bridge
```

2. **Installer les dépendances**
```bash
composer install
npm install
```

3. **Configuration de l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configuration de la base de données**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=autotravel_bridge
DB_USERNAME=root
DB_PASSWORD=
```

5. **Exécuter les migrations**
```bash
php artisan migrate
```

6. **Installer les dépendances supplémentaires**
```bash
composer require stripe/stripe-php
composer require spatie/laravel-permission
composer require spatie/laravel-activitylog
```

## 🔧 Configuration

### Variables d'environnement

```env
# Stripe
STRIPE_SECRET=sk_test_...
STRIPE_PUBLISHABLE=pk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...

# Flutterwave
FLUTTERWAVE_SECRET_KEY=FLWSECK_TEST_...
FLUTTERWAVE_PUBLIC_KEY=FLWPUBK_TEST_...
FLUTTERWAVE_WEBHOOK_SECRET=...

# GDS Sabre
SABRE_API_KEY=your_sabre_api_key
SABRE_SECRET=your_sabre_secret
SABRE_BASE_URL=https://api.sabre.com
SABRE_ENVIRONMENT=test

# GDS Amadeus
AMADEUS_API_KEY=your_amadeus_api_key
AMADEUS_SECRET=your_amadeus_secret
AMADEUS_BASE_URL=https://test.api.amadeus.com
AMADEUS_ENVIRONMENT=test

# IATA/BSP
IATA_ACCOUNT_NUMBER=your_iata_account
IATA_BSP_NUMBER=your_bsp_number
IATA_VIRTUAL_CARD_NUMBER=your_virtual_card
IATA_VIRTUAL_CARD_CVV=your_cvv
IATA_VIRTUAL_CARD_EXPIRY=your_expiry
```

## 📡 API Documentation

### Endpoints publics

#### 1. Recherche de vols
```http
POST /api/v1/flights/search
```

**Body:**
```json
{
    "origin": "CDG",
    "destination": "DKR",
    "departure_date": "2024-02-15",
    "return_date": "2024-02-20",
    "passengers": {
        "adults": 2,
        "children": 1,
        "infants": 0
    },
    "class": "economy",
    "provider": "sabre"
}
```

#### 2. Création de réservation
```http
POST /api/v1/bookings
```

**Body:**
```json
{
    "agency_code": "AG001",
    "flight_details": {
        "flight_number": "AF123",
        "departure": "CDG",
        "arrival": "DKR",
        "departure_time": "2024-02-15T10:00:00",
        "arrival_time": "2024-02-15T14:30:00"
    },
    "passengers": [
        {
            "type": "adult",
            "first_name": "Jean",
            "last_name": "Dupont",
            "birth_date": "1985-05-15",
            "passport_number": "123456789"
        }
    ],
    "customer_name": "Jean Dupont",
    "customer_email": "jean.dupont@email.com",
    "customer_phone": "+33123456789",
    "travel_date": "2024-02-15",
    "total_amount": 350.00
}
```

#### 3. Traitement du paiement
```http
POST /api/v1/payments/process
```

**Body:**
```json
{
    "booking_reference": "BK123456789",
    "payment_method": "card",
    "payment_provider": "stripe",
    "currency": "EUR",
    "payment_method_id": "pm_123456789",
    "return_url": "https://agence.com/confirmation"
}
```

#### 4. Statut d'une réservation
```http
GET /api/v1/bookings/{reference}/status
```

### Endpoints protégés (Agences)

#### Dashboard agence
```http
GET /api/v1/agency/dashboard
Authorization: Bearer {token}
```

#### Liste des réservations
```http
GET /api/v1/agency/bookings?status=confirmed&date_from=2024-01-01
Authorization: Bearer {token}
```

#### Rapport de ventes
```http
GET /api/v1/agency/reports/sales?date_from=2024-01-01&date_to=2024-01-31
Authorization: Bearer {token}
```

## 🔄 Workflow de réservation

1. **Client visite le site d'une agence partenaire**
2. **Sélectionne un vol** → API `/flights/search`
3. **Procède au paiement** → API `/payments/process`
4. **Plateforme effectue le split automatique :**
   - Billet : 350 € → Compte IATA
   - Commission : 20 € → Compte agence
5. **API GDS émet automatiquement le billet**
6. **Client reçoit confirmation + e-ticket**
7. **Agence suit tout dans son back-office**

## 🛠️ Services

### GdsService
Gère les interactions avec les GDS (Sabre, Amadeus, Galileo)

```php
use App\Services\GdsService;

$gdsService = new GdsService();

// Recherche de vols
$flights = $gdsService->searchFlights($searchCriteria);

// Création de réservation
$booking = $gdsService->createBooking($booking);

// Émission de ticket
$ticket = $gdsService->issueTicket($booking);
```

### PaymentService
Gère les paiements avec split automatique

```php
use App\Services\PaymentService;

$paymentService = new PaymentService();

// Traitement du paiement
$result = $paymentService->processPayment($booking, $paymentData);
```

## 📊 Modèles de données

### Agency
```php
{
    "id": 1,
    "name": "Agence Voyages Plus",
    "code": "AG001",
    "email": "contact@agence.com",
    "commission_rate": 5.75,
    "status": "active",
    "iata_number": "12345678",
    "bsp_number": "BSP001"
}
```

### Booking
```php
{
    "id": 1,
    "reference": "BK123456789",
    "customer_name": "Jean Dupont",
    "total_amount": 350.00,
    "commission_amount": 20.13,
    "net_amount": 329.87,
    "status": "confirmed",
    "pnr": "ABC123",
    "ticket_number": "1234567890123"
}
```

### Payment
```php
{
    "id": 1,
    "payment_reference": "PAY123456789",
    "amount": 350.00,
    "commission_amount": 20.13,
    "net_amount": 329.87,
    "status": "successful",
    "payment_method": "card",
    "payment_provider": "stripe"
}
```

## 🔐 Sécurité

- Authentification via Laravel Sanctum
- Validation stricte des données d'entrée
- Logs d'activité pour toutes les opérations
- Chiffrement des données sensibles
- Respect des normes PCI DSS pour les paiements

## 📈 Monitoring

- Logs détaillés de toutes les transactions
- Suivi des performances GDS
- Alertes en cas d'échec de paiement
- Métriques de conversion et de commission

## 🚀 Déploiement

### Production
```bash
# Optimisation
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Queue workers
php artisan queue:work --daemon
php artisan horizon

# Monitoring
php artisan schedule:work
```

### Docker (optionnel)
```bash
docker-compose up -d
```

## 🤝 Intégration

### Widget JavaScript
```html
<script src="https://api.autotravel-bridge.com/widget.js"></script>
<div id="autotravel-widget" data-agency-code="AG001"></div>
```

### Webhooks
```php
// Webhook Stripe
Route::post('/webhooks/stripe', [WebhookController::class, 'stripe']);

// Webhook Flutterwave
Route::post('/webhooks/flutterwave', [WebhookController::class, 'flutterwave']);
```

## 📞 Support

- **Email**: support@autotravel-bridge.com
- **Documentation**: https://docs.autotravel-bridge.com
- **API Status**: https://status.autotravel-bridge.com

## 📄 Licence

MIT License - voir le fichier [LICENSE](LICENSE) pour plus de détails.

---

**AutoTravel Bridge** - Révolutionner les réservations aériennes en Afrique 🛫
