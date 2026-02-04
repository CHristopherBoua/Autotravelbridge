# Tableau de Bord d'Administration - AutoTravel Bridge

## Accès au tableau de bord

### URL d'accès
```
http://localhost:8000/admin?key=autotravel2024
```

### Sécurité
- **Clé d'accès** : `autotravel2024` (à changer en production)
- **Méthode** : Ajouter `?key=autotravel2024` à l'URL ou header `X-Admin-Key: autotravel2024`

## Fonctionnalités principales

### 1. Tableau de bord principal
- **Vue d'ensemble** : Statistiques globales de la plateforme
- **Agences** : Nombre total et actives
- **Réservations** : Total des réservations
- **Ventes** : Chiffre d'affaires du mois
- **Commissions** : Commissions générées

### 2. Graphiques et visualisations
- **Évolution des ventes** : Graphique linéaire sur 7 jours
- **Top 5 des agences** : Classement par performance
- **Activité récente** : Dernières réservations

### 3. Gestion des agences
- **Liste complète** : Toutes les agences avec leurs statistiques
- **Filtres** : Par statut, recherche par nom/code
- **Actions** : Voir détails, modifier, supprimer
- **Statistiques par agence** : Réservations, ventes, commissions

### 4. Suivi des réservations
- **Toutes les réservations** : Vue globale de toutes les agences
- **Filtres avancés** : Par agence, statut, date, client
- **Détails complets** : Informations client, paiements, GDS

### 5. Monitoring des paiements
- **Tous les paiements** : Vue globale des transactions
- **Filtres** : Par provider, statut, agence
- **Détails** : Montants, commissions, split automatique

### 6. Rapports et analyses
- **Rapport global** : Statistiques globales avec filtres de date
- **Rapport agences** : Performance détaillée par agence
- **Rapport paiements** : Analyse des transactions par provider

## API Endpoints d'administration

### Dashboard principal
```http
GET /api/v1/admin/dashboard
```

### Gestion des agences
```http
GET /api/v1/admin/agencies
GET /api/v1/admin/agencies/{id}
POST /api/v1/admin/agencies
PUT /api/v1/admin/agencies/{id}
DELETE /api/v1/admin/agencies/{id}
```

### Réservations
```http
GET /api/v1/admin/bookings
GET /api/v1/admin/bookings/{id}
```

### Paiements
```http
GET /api/v1/admin/payments
GET /api/v1/admin/payments/{id}
```

### Rapports
```http
GET /api/v1/admin/reports/global?date_from=2024-01-01&date_to=2024-01-31
GET /api/v1/admin/reports/agencies?date_from=2024-01-01&date_to=2024-01-31
GET /api/v1/admin/reports/payments?date_from=2024-01-01&date_to=2024-01-31
```

## Statistiques disponibles

### Vue d'ensemble
- **Agences** : Total, actives, inactives
- **Réservations** : Total, confirmées, en attente
- **Ventes** : Total, du jour, du mois
- **Commissions** : Total, du jour, du mois

### Par agence
- **Performance** : Nombre de réservations, CA, commissions
- **Taux de conversion** : Réservations confirmées vs total
- **Taux de paiement** : Paiements réussis vs total

### Par période
- **Évolution temporelle** : Ventes par jour/semaine/mois
- **Saisonnalité** : Analyse des pics et creux
- **Tendances** : Croissance, régression

## Fonctionnalités avancées

### Filtres et recherche
- **Recherche globale** : Par référence, client, agence
- **Filtres de date** : Période personnalisable
- **Filtres de statut** : Réservations, paiements, agences
- **Filtres géographiques** : Par pays, région

### Export et reporting
- **Export CSV** : Données tabulaires
- **Export PDF** : Rapports formatés
- **Graphiques** : Visualisations interactives
- **Alertes** : Notifications automatiques

### Monitoring en temps réel
- **Activité live** : Nouvelles réservations, paiements
- **Alertes** : Échecs de paiement, problèmes GDS
- **Métriques** : Performance système, temps de réponse

## Sécurité et permissions

### Authentification
- **Clé d'accès** : Authentification par clé secrète
- **Session** : Gestion des sessions administrateur
- **Logs** : Traçabilité des actions

### Permissions
- **Lecture seule** : Consultation des données
- **Modification** : Édition des agences
- **Suppression** : Suppression d'agences (avec vérifications)

### Audit
- **Logs d'accès** : Connexions, actions
- **Historique** : Modifications, suppressions
- **Backup** : Sauvegarde automatique des données

## Configuration

### Variables d'environnement
```env
# Clé d'accès administration
ADMIN_KEY=autotravel2024

# Limites de pagination
ADMIN_PAGINATION=15

# Timeout des requêtes
ADMIN_TIMEOUT=30
```

### Personnalisation
- **Thème** : Couleurs, logo, branding
- **Métriques** : KPIs personnalisables
- **Alertes** : Seuils configurables
- **Rapports** : Formats personnalisables

## Maintenance

### Sauvegarde
- **Base de données** : Sauvegarde automatique quotidienne
- **Logs** : Rotation automatique
- **Fichiers** : Sauvegarde des uploads

### Monitoring
- **Performance** : Temps de réponse, utilisation CPU/RAM
- **Erreurs** : Logs d'erreur, alertes
- **Disponibilité** : Uptime, health checks

### Mises à jour
- **Sécurité** : Correctifs automatiques
- **Fonctionnalités** : Nouvelles fonctionnalités
- **Compatibilité** : Mises à jour des dépendances

## Support et assistance

### Documentation
- **Guide utilisateur** : Tutoriels, FAQ
- **API Reference** : Documentation technique
- **Changelog** : Historique des versions

### Support technique
- **Email** : support@autotravelbridge.com
- **Téléphone** : +33 1 23 45 67 89
- **Chat** : Support en ligne

### Formation
- **Webinaires** : Sessions de formation
- **Vidéos** : Tutoriels vidéo
- **Certification** : Programme de certification

---

**Note** : Ce tableau de bord est conçu pour une utilisation professionnelle. En production, il est recommandé de :
- Changer la clé d'accès par défaut
- Mettre en place une authentification robuste
- Configurer des alertes de sécurité
- Effectuer des sauvegardes régulières
- Monitorer les performances 