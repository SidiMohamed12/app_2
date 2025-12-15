# 🏫 Guide d'implémentation pour les ÉCOLES

## Ce que votre école doit développer

Pour recevoir les factures et les notifications de paiement, votre école doit créer **2 endpoints API** :

---

## 1️⃣ Endpoint : Recevoir les factures

### **POST** `/api/invoices`

Cet endpoint reçoit les factures envoyées par le système de facturation.

### Headers requis
```
Content-Type: application/json
X-API-Key: votre_cle_api_secrete
```

### Body reçu (JSON)
```json
{
  "invoice_reference": "INV-2025-001",
  "nom_ecole": "École Primaire Al-Azhar",
  "date": "2025-12-10",
  "montant": 50000,
  "services": ["Scolarité", "Cantine", "Transport"],
  "payment": {
    "montant_payement": 50000,
    "banque": "bankily",
    "code_transaction": "TRX-A1B2C3D4E5F6",
    "date": "2025-12-10T14:30:00Z"
  }
}
```

### Réponse attendue
```json
{
  "success": true,
  "message": "Facture reçue avec succès"
}
```

### Exemple Laravel Controller

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Payment;

class InvoiceWebhookController extends Controller
{
    public function receive(Request $request)
    {
        // Valider la clé API
        $apiKey = $request->header('X-API-Key');
        if ($apiKey !== config('app.external_api_key')) {
            return response()->json([
                'success' => false,
                'message' => 'Clé API invalide'
            ], 401);
        }

        // Valider les données
        $validated = $request->validate([
            'invoice_reference' => 'required|string|unique:invoices,invoice_reference',
            'nom_ecole' => 'required|string',
            'date' => 'required|date',
            'montant' => 'required|numeric',
            'services' => 'required|array',
            'payment' => 'required|array',
            'payment.montant_payement' => 'required|numeric',
            'payment.banque' => 'required|in:bankily,sedad,masrivi',
            'payment.code_transaction' => 'required|string|unique:payments,code_transaction',
            'payment.date' => 'required|date',
        ]);

        // Créer la facture
        $invoice = Invoice::create([
            'invoice_reference' => $validated['invoice_reference'],
            'nom_ecole' => $validated['nom_ecole'],
            'date' => $validated['date'],
            'montant' => $validated['montant'],
            'services' => $validated['services'],
            'status' => 'pending',
        ]);

        // Créer le paiement
        Payment::create([
            'invoice_id' => $invoice->id,
            'montant_payement' => $validated['payment']['montant_payement'],
            'banque' => $validated['payment']['banque'],
            'code_transaction' => $validated['payment']['code_transaction'],
            'date' => $validated['payment']['date'],
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Facture reçue avec succès'
        ], 200);
    }
}
```

---

## 2️⃣ Endpoint : Recevoir les notifications de paiement

### **POST** `/api/webhooks/payment`

Cet endpoint reçoit les notifications quand un paiement est **confirmé** ou **refusé**.

### Headers requis
```
Content-Type: application/json
X-API-Key: votre_cle_api_secrete
```

### Body reçu (Confirmation)
```json
{
  "code_transaction": "TRX-A1B2C3D4E5F6",
  "status": "confirmed",
  "montant_payement": 50000,
  "banque": "bankily",
  "confirmed_at": "2025-12-10T15:00:00Z"
}
```

### Body reçu (Refus)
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

### Réponse attendue
```json
{
  "success": true,
  "message": "Notification reçue"
}
```

### Exemple Laravel Controller

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentWebhookController extends Controller
{
    public function receive(Request $request)
    {
        // Valider la clé API
        $apiKey = $request->header('X-API-Key');
        if ($apiKey !== config('app.external_api_key')) {
            return response()->json([
                'success' => false,
                'message' => 'Clé API invalide'
            ], 401);
        }

        // Valider les données
        $validated = $request->validate([
            'code_transaction' => 'required|string|exists:payments,code_transaction',
            'status' => 'required|in:confirmed,refused',
            'montant_payement' => 'required|numeric',
            'banque' => 'required|in:bankily,sedad,masrivi',
            'confirmed_at' => 'required_if:status,confirmed|date',
            'refused_at' => 'required_if:status,refused|date',
            'refusal_reason' => 'required_if:status,refused|string',
        ]);

        // Trouver le paiement
        $payment = Payment::where('code_transaction', $validated['code_transaction'])
            ->firstOrFail();

        // Mettre à jour selon le statut
        if ($validated['status'] === 'confirmed') {
            $payment->update([
                'status' => 'confirmed',
                'confirmed_at' => $validated['confirmed_at'],
            ]);

            // Mettre à jour la facture
            $payment->invoice->update(['status' => 'paid']);

            // TODO: Envoyer notification à l'admin de l'école
            // TODO: Envoyer email/SMS à l'étudiant

        } else {
            $payment->update([
                'status' => 'refused',
                'refused_at' => $validated['refused_at'],
                'refusal_reason' => $validated['refusal_reason'],
            ]);

            // Mettre à jour la facture
            $payment->invoice->update(['status' => 'failed']);

            // TODO: Notifier l'échec
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification reçue'
        ], 200);
    }
}
```

---

## 📋 Base de données minimale pour l'école

### Table `invoices`
```sql
CREATE TABLE invoices (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    invoice_reference VARCHAR(255) UNIQUE,
    nom_ecole VARCHAR(255),
    date DATE,
    montant DECIMAL(10,2),
    services JSON,
    status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Table `payments`
```sql
CREATE TABLE payments (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    invoice_id BIGINT,
    montant_payement DECIMAL(10,2),
    banque ENUM('bankily', 'sedad', 'masrivi'),
    code_transaction VARCHAR(255) UNIQUE,
    status ENUM('pending', 'confirmed', 'refused') DEFAULT 'pending',
    date DATETIME,
    confirmed_at TIMESTAMP NULL,
    refused_at TIMESTAMP NULL,
    refusal_reason TEXT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id)
);
```

---

## 🔐 Sécurité

1. **Valider la clé API** dans tous les endpoints
2. **Vérifier les doublons** (`invoice_reference`, `code_transaction`)
3. **Logger tous les appels** pour audit
4. **Utiliser HTTPS** en production

---

## 🧪 Tester localement

### Démarrer un serveur local pour l'école
```bash
php artisan serve --port=8001
```

### Configurer l'URL dans le système de facturation

Dans la table `schools`, mettre à jour :
```sql
UPDATE schools 
SET 
  api_url = 'http://localhost:8001/api/invoices',
  webhook_url = 'http://localhost:8001/api/webhooks/payment',
  api_key = 'test_api_key_2025'
WHERE nom_ecole = 'École Primaire Al-Azhar';
```

---

## ✅ Checklist d'implémentation

- [ ] Créer endpoint `POST /api/invoices`
- [ ] Créer endpoint `POST /api/webhooks/payment`
- [ ] Valider la clé API dans les deux endpoints
- [ ] Créer les tables `invoices` et `payments`
- [ ] Tester la réception de facture
- [ ] Tester la notification de confirmation
- [ ] Tester la notification de refus
- [ ] Ajouter des logs pour le debugging
- [ ] Implémenter les notifications (email/SMS)

---

**Besoin d'aide ? Consultez le README principal du système de facturation.**
