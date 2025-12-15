# API de Gestion de Facturation Scolaire

## 📋 Description

Système d'API Laravel 12 pour envoyer des factures aux écoles et gérer les paiements avec notifications automatiques via webhooks.

## 🚀 Technologies utilisées

- **Laravel 12** (PHP 8.3)
- **MySQL** (base de données)
- **Guzzle HTTP** (appels API)
- **Events & Listeners** (webhooks automatiques)

## 📦 Installation

### 1. Cloner et installer les dépendances

```bash
cd C:\laragon\www\test_api_facture
composer install
```

### 2. Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configurer la base de données

Modifier le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=api_facture
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Créer la base de données

```sql
CREATE DATABASE api_facture;
```

### 5. Exécuter les migrations et seeders

```bash
php artisan migrate
php artisan db:seed
```

### 6. Démarrer le serveur

```bash
php artisan serve
```

L'API sera accessible sur : `http://localhost:8000`

---

## 📚 Structure de la base de données

### Tables principales

- **schools** : Liste des écoles partenaires
- **invoices** : Factures envoyées aux écoles
- **payments** : Informations de paiement
- **payment_notifications** : Historique des webhooks envoyés
- **api_logs** : Logs de tous les appels API

---

## 🔌 Endpoints API

### 1. Créer et envoyer une facture

**POST** `/api/invoices`

**Body (JSON)** :
```json
{
  "nom_ecole": "École Primaire Al-Azhar",
  "date": "2025-12-10",
  "montant": 50000,
  "services": ["Scolarité", "Cantine", "Transport"]
}
```

**Réponse (201)** :
```json
{
  "success": true,
  "message": "Facture créée et envoyée avec succès.",
  "data": {
    "id": 1,
    "invoice_reference": "INV-2025-001",
    "nom_ecole": "École Primaire Al-Azhar",
    "date": "2025-12-10",
    "montant": 50000,
    "services": ["Scolarité", "Cantine", "Transport"],
    "status": "sent",
    "payment": {
      "id": 1,
      "montant_payement": 50000,
      "banque": "bankily",
      "code_transaction": "TRX-A1B2C3D4E5F6",
      "status": "pending",
      "date": "2025-12-10T14:30:00Z"
    }
  }
}
```

---

### 2. Confirmer un paiement

**PUT** `/api/payments/{payment_id}/confirm`

**Body (JSON)** :
```json
{
  "status": "confirmed"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "message": "Paiement confirmé et notification envoyée à l'école.",
  "data": {
    "id": 1,
    "montant_payement": 50000,
    "banque": "bankily",
    "code_transaction": "TRX-A1B2C3D4E5F6",
    "status": "confirmed",
    "confirmed_at": "2025-12-10T15:00:00Z"
  }
}
```

**Webhook envoyé automatiquement à l'école** :
```json
{
  "code_transaction": "TRX-A1B2C3D4E5F6",
  "status": "confirmed",
  "montant_payement": 50000,
  "banque": "bankily",
  "confirmed_at": "2025-12-10T15:00:00Z"
}
```

---

### 3. Refuser un paiement

**PUT** `/api/payments/{payment_id}/refuse`

**Body (JSON)** :
```json
{
  "status": "refused",
  "refusal_reason": "Fonds insuffisants"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "message": "Paiement refusé et notification envoyée à l'école.",
  "data": {
    "id": 1,
    "montant_payement": 50000,
    "banque": "bankily",
    "code_transaction": "TRX-A1B2C3D4E5F6",
    "status": "refused",
    "refused_at": "2025-12-10T15:00:00Z",
    "refusal_reason": "Fonds insuffisants"
  }
}
```

**Webhook envoyé automatiquement à l'école** :
```json
{
  "code_transaction": "TRX-A1B2C3D4E5F6",
  "status": "refused",
  "montant_payement": 50000,
  "banque": "bankily",
  "refused_at": "2025-12-10T15:00:00Z",
  "refusal_reason": "Fonds insuffisants"
}
```

---

### 4. Lister toutes les factures

**GET** `/api/invoices`

**Réponse (200)** :
```json
{
  "success": true,
  "data": [...],
  "meta": {
    "current_page": 1,
    "total": 50,
    "per_page": 15
  }
}
```

---

### 5. Obtenir une facture spécifique

**GET** `/api/invoices/{invoice_id}`

---

### 6. Obtenir les factures d'une école

**GET** `/api/invoices/school/{school_id}`

---

### 7. Obtenir un paiement par code transaction

**GET** `/api/payments/transaction/{code_transaction}`

---

### 8. Lister tous les paiements

**GET** `/api/payments`

---

## 🔔 Système de Webhooks automatiques

### Fonctionnement

Quand vous **confirmez** ou **refusez** un paiement :

1. Le statut est mis à jour dans votre base de données
2. Un **Event** est déclenché (`PaymentConfirmed` ou `PaymentRefused`)
3. Un **Listener** envoie automatiquement une requête HTTP à l'URL webhook de l'école
4. Le système réessaie **3 fois** en cas d'échec (avec délai de 5s, 10s, 15s)
5. Tout est tracé dans la table `payment_notifications`

### Configuration des écoles

Les écoles doivent avoir leur `webhook_url` configuré dans la table `schools` :

```php
'webhook_url' => 'http://ecole-exemple.com/api/webhooks/payment'
```

---

## 🏫 Ce que l'école doit implémenter

L'école doit créer un endpoint pour recevoir les notifications :

**POST** `/api/webhooks/payment`

**Headers** :
```
X-API-Key: {api_key_de_lecole}
Content-Type: application/json
```

**Body reçu (confirmation)** :
```json
{
  "code_transaction": "TRX-A1B2C3D4E5F6",
  "status": "confirmed",
  "montant_payement": 50000,
  "banque": "bankily",
  "confirmed_at": "2025-12-10T15:00:00Z"
}
```

**Body reçu (refus)** :
```json
{
  "code_transaction": "TRX-A1B2C3D4E5F6",
  "status": "refused",
  "montant_payement": 50000,
  "banque": "bankily",
  "refused_at": "2025-12-10T15:00:00Z",
  "refusal_reason": "Fonds insuffisants"
}
```

**Réponse attendue** : `200 OK`

---

## 🧪 Tester avec Postman

### Collection Postman

Importer cette collection pour tester l'API :

```json
{
  "info": {
    "name": "API Facturation Scolaire"
  },
  "item": [
    {
      "name": "Créer facture",
      "request": {
        "method": "POST",
        "url": "http://localhost:8000/api/invoices",
        "header": [{"key": "Content-Type", "value": "application/json"}],
        "body": {
          "mode": "raw",
          "raw": "{\n  \"nom_ecole\": \"École Primaire Al-Azhar\",\n  \"date\": \"2025-12-10\",\n  \"montant\": 50000,\n  \"services\": [\"Scolarité\", \"Cantine\"]\n}"
        }
      }
    }
  ]
}
```

---

## 📊 Logs et monitoring

- **API Logs** : Table `api_logs` pour tous les appels externes
- **Webhooks** : Table `payment_notifications` avec statut de livraison
- **Laravel Logs** : `storage/logs/laravel.log`

---

## 🛠️ Commandes utiles

```bash
# Voir les routes
php artisan route:list

# Nettoyer le cache
php artisan cache:clear
php artisan config:clear

# Rollback migrations
php artisan migrate:rollback

# Créer une nouvelle école manuellement
php artisan tinker
>>> School::create(['nom_ecole' => 'Test', 'is_active' => true]);
```

---

## 📝 Banques supportées

- **bankily**
- **sedad**
- **masrivi**

La banque est sélectionnée **aléatoirement** lors de la création du paiement.

---

## 🔐 Sécurité

- Ajouter l'authentification via **Laravel Sanctum** (déjà installé dans DrimApp)
- Valider les clés API (`X-API-Key`) pour les webhooks
- Utiliser HTTPS en production

---

## 📞 Support

Pour toute question, consultez la documentation Laravel :
- https://laravel.com/docs/12.x

---

## 🎉 Bon développement !
