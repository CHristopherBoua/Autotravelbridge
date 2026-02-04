# Architecture AutoTravel Bridge

## 🏗️ Vue d'ensemble

AutoTravel Bridge est une plateforme middleware qui connecte les agences de voyage aux systèmes GDS (Global Distribution Systems) et aux passerelles de paiement. L'architecture est conçue pour séparer clairement les interfaces publiques et privées.

## 🔗 API Publique (Pour les agences externes)

### Endpoint de base
```
https://api.autotravelbridge.com/api/v1/
```

### Authentification
- **Méthode** : Bearer Token (Sanctum)
- **Obtention** : `/api/v1/agencies/login`
- **En-tête** : `Authorization: Bearer {token}`

### Routes disponibles

#### 🔐 Authentification
```
POST /api/v1/agencies/register    # Inscription d'une nouvelle agence
POST /api/v1/agencies/login       # Connexion agence
POST /api/v1/agencies/logout      # Déconnexion
```

#### 👤 Profil agence
```
GET  /api/v1/agencies/profile     # Récupérer le profil
PUT  /api/v1/agencies/profile     # Mettre à jour le profil
```

#### 📅 Réservations
```
GET    /api/v1/agencies/bookings              # Liste des réservations
POST   /api/v1/agencies/bookings              # Créer une réservation
GET    /api/v1/agencies/bookings/{id}         # Détails d'une réservation
PUT    /api/v1/agencies/bookings/{id}         # Modifier une réservation
DELETE /api/v1/agencies/bookings/{id}         # Supprimer une réservation
POST   /api/v1/agencies/bookings/{id}/confirm # Confirmer une réservation
POST   /api/v1/agencies/bookings/{id}/cancel  # Annuler une réservation
```

#### 💳 Paiements
```
GET    /api/v1/agencies/payments              # Liste des paiements
POST   /api/v1/agencies/payments              # Créer un paiement
GET    /api/v1/agencies/payments/{id}         # Détails d'un paiement
POST   /api/v1/agencies/payments/{id}/process # Traiter un paiement
```

#### 🌐 GDS (Global Distribution Systems)
```
GET  /api/v1/agencies/gds/search      # Recherche de vols/hôtels
GET  /api/v1/agencies/gds/availability # Vérifier la disponibilité
POST /api/v1/agencies/gds/booking     # Créer une réservation GDS
```

### Exemple d'utilisation

```bash
# Connexion
curl -X POST https://api.autotravelbridge.com/api/v1/agencies/login \
  -H "Content-Type: application/json" \
  -d '{"email": "agence@example.com", "password": "password123"}'

# Utilisation avec token
curl -X GET https://api.autotravelbridge.com/api/v1/agencies/bookings \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

## 🛡️ Interface d'Administration (Pour nous)

### Accès
```
https://admin.autotravelbridge.com/admin/login
```

### Authentification
- **Interface web** : Formulaire de connexion
- **Session** : Cookies sécurisés
- **API interne** : Tokens Sanctum (pour l'interface)

### Routes web

#### 🔐 Authentification
```
GET  /admin/login                    # Page de connexion
POST /admin/login                    # Traitement connexion
POST /admin/logout                   # Déconnexion
```

#### 📊 Dashboard
```
GET  /admin/dashboard                # Interface principale
GET  /admin/api/dashboard            # Données du dashboard
GET  /admin/api/agencies             # Liste des agences
GET  /admin/api/bookings             # Liste des réservations
GET  /admin/api/payments             # Liste des paiements
GET  /admin/api/reports/global       # Rapports globaux
```

### Comptes d'administration

| Rôle | Email | Permissions |
|------|-------|-------------|
| Super Admin | admin@autotravelbridge.com | Toutes les permissions |
| Manager | manager@autotravelbridge.com | Gestion opérationnelle |
| Superviseur | supervisor@autotravelbridge.com | Surveillance |
| Lecteur | viewer@autotravelbridge.com | Lecture seule |

## 🔒 Sécurité

### API Publique
- **Rate limiting** : 1000 requêtes/heure par agence
- **Validation** : Toutes les entrées validées
- **Logs** : Toutes les actions loggées
- **HTTPS** : Obligatoire en production

### Interface Admin
- **Authentification** : Double facteur recommandé
- **Sessions** : Expiration automatique
- **Permissions** : Système granulaire
- **Audit** : Logs complets des actions

## 📊 Monitoring

### Métriques API
- Nombre de requêtes par agence
- Temps de réponse
- Taux d'erreur
- Utilisation des endpoints

### Métriques Admin
- Connexions administrateurs
- Actions effectuées
- Performance du dashboard
- Alertes système

## 🚀 Déploiement

### Environnements
- **Développement** : `dev.autotravelbridge.com`
- **Staging** : `staging.autotravelbridge.com`
- **Production** : `api.autotravelbridge.com`

### Configuration
- **Base de données** : MySQL 8.0+
- **Cache** : Redis
- **Queue** : Laravel Horizon
- **Storage** : AWS S3

## 📝 Documentation API

La documentation complète de l'API est disponible via Swagger :
```
https://api.autotravelbridge.com/docs
```

## 🔧 Support

Pour toute question technique :
- **Email** : tech@autotravelbridge.com
- **Documentation** : https://docs.autotravelbridge.com
- **Status** : https://status.autotravelbridge.com 