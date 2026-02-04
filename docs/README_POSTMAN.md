# 📚 Documentation Postman - AutoTravel Bridge API

## 🚀 Installation et Configuration

### 1. Import de la Collection

1. Ouvrez Postman
2. Cliquez sur **Import**
3. Importez les fichiers suivants :
   - `AUTO_TRAVEL_BRIDGE_API_POSTMAN.json` (Collection)
   - `AUTO_TRAVEL_BRIDGE_ENVIRONMENT.json` (Environnement)

### 2. Configuration de l'Environnement

1. Sélectionnez l'environnement **"AutoTravel Bridge - Production"**
2. Vérifiez que l'URL de base est correcte : `https://api.autotravelbridge.com`
3. Modifiez les variables selon vos besoins (email, mot de passe, etc.)

## 🔐 Authentification

### Workflow d'Authentification

1. **Inscription** : Utilisez l'endpoint `POST /api/v1/agencies/register` pour créer un compte
2. **Connexion** : Utilisez `POST /api/v1/agencies/login` pour obtenir un token
3. **Token automatique** : Le token est automatiquement sauvegardé dans les variables d'environnement
4. **Utilisation** : Tous les endpoints protégés utilisent automatiquement le token

### Variables d'Environnement

| Variable | Description | Exemple |
|----------|-------------|---------|
| `base_url` | URL de base de l'API | `https://api.autotravelbridge.com` |
| `auth_token` | Token d'authentification (auto-généré) | `1|abc123...` |
| `agency_email` | Email de l'agence | `contact@agencevoyagesplus.com` |
| `agency_password` | Mot de passe de l'agence | `MotDePasse123!` |
| `booking_reference` | Référence de réservation | `BK1703123456ABC123` |
| `payment_reference` | Référence de paiement | `PAY1703123456XYZ789` |

## 📋 Structure de la Collection

### 🔐 Authentification
- **Inscription Agence** : Création d'un nouveau compte agence
- **Connexion Agence** : Authentification et obtention du token
- **Déconnexion Agence** : Invalidation du token

### 👤 Profil Agence
- **Récupérer le Profil** : Obtenir les informations de l'agence
- **Mettre à jour le Profil** : Modifier les informations de l'agence

### ✈️ Recherche de Vols
- **Rechercher des Vols** : Recherche de vols via les systèmes GDS

### 📅 Réservations
- **Créer une Réservation** : Création d'une nouvelle réservation
- **Vérifier le Statut** : Vérification du statut d'une réservation
- **Lister les Réservations** : Liste des réservations de l'agence
- **Détails d'une Réservation** : Informations complètes d'une réservation
- **Confirmer/Annuler** : Gestion du cycle de vie des réservations

### 💳 Paiements
- **Méthodes de Paiement** : Obtenir les méthodes disponibles
- **Traiter un Paiement** : Traitement des transactions
- **Vérifier un Paiement** : Vérification du statut
- **Rembourser** : Gestion des remboursements
- **Statut Paiement** : Vérification par référence

### 🌐 GDS (Global Distribution Systems)
- **Recherche GDS** : Recherche dans les systèmes GDS
- **Vérifier Disponibilité** : Vérification de disponibilité
- **Créer Réservation GDS** : Création dans le système GDS

### 🔗 Webhooks
- **Webhook Stripe** : Notifications de paiement Stripe
- **Webhook PayPal** : Notifications de paiement PayPal

## 🧪 Tests Automatiques

La collection inclut des tests automatiques qui :

1. **Vérifient les codes de statut** (200, 201)
2. **Valident la structure des réponses** (propriété `success`)
3. **Sauvegardent automatiquement le token** après connexion
4. **Gèrent l'authentification** automatiquement

## 📝 Exemples d'Utilisation

### Recherche de Vols

```json
{
  "origin": "CDG",
  "destination": "JFK",
  "departure_date": "2024-02-15",
  "return_date": "2024-02-22",
  "passengers": {
    "adults": 2,
    "children": 1,
    "infants": 0
  },
  "class": "economy",
  "provider": "sabre"
}
```

### Création de Réservation

```json
{
  "agency_code": "AG001",
  "flight_details": {
    "airline": "Air France",
    "flight_number": "AF001",
    "origin": "CDG",
    "destination": "JFK",
    "departure_time": "2024-02-15T10:00:00Z",
    "arrival_time": "2024-02-15T13:00:00Z",
    "class": "economy"
  },
  "passengers": [
    {
      "type": "adult",
      "first_name": "Jean",
      "last_name": "Dupont",
      "date_of_birth": "1985-05-15",
      "passport_number": "FR123456789"
    }
  ],
  "customer_name": "Jean Dupont",
  "customer_email": "jean.dupont@email.com",
  "customer_phone": "+33123456789",
  "travel_date": "2024-02-15",
  "total_amount": 1200.00
}
```

### Traitement de Paiement

```json
{
  "booking_reference": "BK1703123456ABC123",
  "payment_method": "card",
  "payment_provider": "stripe",
  "currency": "EUR",
  "payment_method_id": "pm_card_visa",
  "return_url": "https://monapp.com/payment/success",
  "cancel_url": "https://monapp.com/payment/cancel"
}
```

## 🔧 Configuration Avancée

### Variables Dynamiques

Vous pouvez utiliser des variables dynamiques dans vos requêtes :

- `{{base_url}}` : URL de base
- `{{auth_token}}` : Token d'authentification
- `{{booking_reference}}` : Référence de réservation
- `{{payment_reference}}` : Référence de paiement

### Scripts de Pré-requête

La collection inclut des scripts qui :
- Gèrent automatiquement l'authentification
- Valident les tokens
- Préparent les données de requête

### Scripts de Test

Les tests automatiques :
- Vérifient les codes de statut
- Valident la structure des réponses
- Sauvegardent les tokens
- Gèrent les erreurs

## 🚨 Gestion des Erreurs

### Codes d'Erreur Courants

| Code | Description | Solution |
|------|-------------|----------|
| 401 | Non authentifié | Vérifiez le token d'authentification |
| 403 | Accès refusé | Vérifiez les permissions de l'agence |
| 404 | Ressource non trouvée | Vérifiez l'ID ou la référence |
| 422 | Données invalides | Vérifiez le format des données |
| 500 | Erreur serveur | Contactez le support technique |

### Validation des Données

Tous les endpoints valident :
- Format des emails
- Taille des chaînes de caractères
- Types de données
- Champs obligatoires

## 📊 Monitoring et Logs

### Métriques Disponibles

- Temps de réponse des requêtes
- Taux de succès des opérations
- Utilisation des endpoints
- Erreurs et exceptions

### Logs d'Activité

Toutes les actions sont loggées :
- Authentification
- Création de réservations
- Traitement de paiements
- Erreurs système

## 🔒 Sécurité

### Authentification

- **Bearer Token** : Utilisation de tokens Sanctum
- **Expiration** : Tokens avec expiration automatique
- **Renouvellement** : Processus de renouvellement automatique

### Validation

- **Rate Limiting** : 1000 requêtes/heure par agence
- **Validation des entrées** : Toutes les données validées
- **Sanitisation** : Protection contre les injections

### HTTPS

- **Obligatoire** : Toutes les communications en HTTPS
- **Certificats** : Certificats SSL/TLS valides
- **HSTS** : Headers de sécurité HTTP

## 📞 Support

### Documentation

- **API Docs** : https://api.autotravelbridge.com/docs
- **Status Page** : https://status.autotravelbridge.com
- **Support Email** : tech@autotravelbridge.com

### Environnements

- **Production** : `https://api.autotravelbridge.com`
- **Staging** : `https://staging.autotravelbridge.com`
- **Développement** : `https://dev.autotravelbridge.com`

## 🔄 Mise à Jour

### Version de l'API

- **Version actuelle** : v1
- **Dernière mise à jour** : 15 janvier 2024
- **Compatibilité** : Rétrocompatible

### Changelog

- **v1.0.0** : Version initiale
- **v1.1.0** : Ajout des webhooks
- **v1.2.0** : Amélioration des GDS
- **v1.3.0** : Nouveaux endpoints de paiement

---

**Note** : Cette documentation est mise à jour régulièrement. Vérifiez toujours la version la plus récente sur notre site web. 