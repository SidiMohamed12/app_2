# 🏫 Guide d'Intégration pour les Écoles

## 📋 Vue d'ensemble du système

Vous allez intégrer votre système d'école avec notre **API de Facturation**.

### Ce qui a été fait côté API (notre système) :

✅ **Système complet de gestion de factures**
- Création et envoi de factures vers les écoles
- Gestion des paiements (confirmation/refus)
- Webhooks automatiques pour notifier les écoles
- Interface web pour gérer tout le système
- API REST complète avec 8 endpoints

---

## 🎯 Ce que vous devez faire côté École

Vous devez créer **2 endpoints** dans votre système :

### 1️⃣ Endpoint de Réception de Factures

**But** : Recevoir les factures que nous envoyons

**URL** : `https://votre-ecole.com/api/factures/recevoir`  
**Méthode** : `POST`  
**Content-Type** : `application/json`

**Données reçues** :
```json
{
    "nom_ecole": "École Primaire Al-Azhar",
    "date": "2025-12-10",
    "montant": 50000,
    "services": ["Scolarité", "Cantine", "Transport"],
    "reference": "INV-2025-001"
}
```

**Ce que vous devez faire** :
1. Récupérer les données de la facture
2. Créer un enregistrement de paiement dans votre base de données
3. Générer un code de transaction unique
4. Retourner les informations de paiement

**Réponse attendue** :
```json
{
    "success": true,
    "montant_payement": 50000,
    "banque": "bankily",
    "code_transaction": "TXN-2025-ABC123",
    "date": "2025-12-10 14:30:00"
}
```

**Codes de réponse** :
- `200` : Facture reçue avec succès
- `400` : Données invalides
- `500` : Erreur serveur

---

### 2️⃣ Endpoint de Webhook (Notifications)

**But** : Recevoir les notifications quand un paiement est confirmé ou refusé

**URL** : `https://votre-ecole.com/api/webhooks/paiement`  
**Méthode** : `POST`  
**Content-Type** : `application/json`

**Données reçues** :
```json
{
    "statut": "confirmed",
    "code_transaction": "TXN-2025-ABC123",
    "montant": 50000,
    "reference_facture": "INV-2025-001",
    "date_notification": "2025-12-10 15:00:00",
    "message": "Paiement confirmé avec succès"
}
```

**Valeurs possibles pour `statut`** :
- `"confirmed"` : Paiement confirmé ✅
- `"refused"` : Paiement refusé ❌

**Ce que vous devez faire** :
1. Récupérer le code de transaction
2. Trouver le paiement dans votre base de données
3. Mettre à jour le statut du paiement
4. Marquer la facture comme payée (si confirmé) ou refusée

**Réponse attendue** :
```json
{
    "success": true,
    "message": "Notification reçue"
}
```

**Important** :
- Nous réessayerons 3 fois en cas d'échec (après 1min, 5min, 15min)
- Vous devez répondre rapidement (< 5 secondes recommandé)

---

## 🔧 Configuration dans notre système

Une fois vos endpoints créés, nous devons configurer votre école dans notre base de données :

```sql
UPDATE schools 
SET webhook_url = 'https://votre-ecole.com/api/webhooks/paiement',
    api_url = 'https://votre-ecole.com/api/factures/recevoir'
WHERE nom_ecole = 'École Primaire Al-Azhar';
```

Ou via l'interface :
```php
$school = School::where('nom_ecole', 'École Primaire Al-Azhar')->first();
$school->webhook_url = 'https://votre-ecole.com/api/webhooks/paiement';
$school->api_url = 'https://votre-ecole.com/api/factures/recevoir';
$school->save();
```

---

## 📊 Flux complet du processus

```
┌─────────────────────────────────────────────────────────────────┐
│                    SYSTÈME API FACTURE                          │
│                    (Notre côté)                                 │
└─────────────────────────────────────────────────────────────────┘
                            │
                            │ 1. Créer facture
                            ▼
                    ┌───────────────┐
                    │  POST Facture │
                    │  vers École   │
                    └───────┬───────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────────┐
│                    SYSTÈME ÉCOLE                                │
│                    (Votre côté)                                 │
│                                                                 │
│  2. Recevoir facture                                           │
│  3. Créer paiement en base                                     │
│  4. Générer code transaction                                   │
│  5. Retourner infos paiement                                   │
└─────────────────────────────────────────────────────────────────┘
                            │
                            │ 6. Réponse paiement
                            ▼
┌─────────────────────────────────────────────────────────────────┐
│                    SYSTÈME API FACTURE                          │
│                                                                 │
│  7. Enregistrer paiement                                       │
│  8. Administrateur confirme/refuse                             │
│  9. Envoyer webhook notification                               │
└───────────────────┬─────────────────────────────────────────────┘
                    │
                    │ 10. POST Webhook
                    ▼
┌─────────────────────────────────────────────────────────────────┐
│                    SYSTÈME ÉCOLE                                │
│                                                                 │
│  11. Recevoir notification                                     │
│  12. Mettre à jour statut paiement                             │
│  13. Marquer facture payée/refusée                             │
└─────────────────────────────────────────────────────────────────┘
```

---

## 💻 Exemple d'implémentation (Laravel)

### Endpoint 1 : Recevoir Facture

```php
<?php

namespace App\Http\Controllers\Api;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    public function receiveInvoice(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'nom_ecole' => 'required|string',
            'date' => 'required|date',
            'montant' => 'required|numeric|min:0',
            'services' => 'required|array',
            'reference' => 'required|string|unique:invoices,external_reference'
        ]);

        try {
            // 1. Créer la facture dans votre base
            $invoice = Invoice::create([
                'external_reference' => $validated['reference'],
                'school_name' => $validated['nom_ecole'],
                'date' => $validated['date'],
                'amount' => $validated['montant'],
                'services' => json_encode($validated['services']),
                'status' => 'pending'
            ]);

            // 2. Créer le paiement
            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $validated['montant'],
                'bank' => 'bankily', // ou 'sedad', 'masrivi'
                'transaction_code' => $this->generateTransactionCode(),
                'date' => now(),
                'status' => 'pending'
            ]);

            // 3. Retourner les infos de paiement
            return response()->json([
                'success' => true,
                'montant_payement' => $payment->amount,
                'banque' => $payment->bank,
                'code_transaction' => $payment->transaction_code,
                'date' => $payment->date->format('Y-m-d H:i:s')
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la facture',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function generateTransactionCode()
    {
        return 'TXN-' . date('Y') . '-' . strtoupper(Str::random(6));
    }
}
```

### Endpoint 2 : Recevoir Webhook

```php
<?php

namespace App\Http\Controllers\Api;

use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function handlePaymentNotification(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'statut' => 'required|in:confirmed,refused',
            'code_transaction' => 'required|string',
            'montant' => 'required|numeric',
            'reference_facture' => 'required|string',
            'date_notification' => 'required|date',
            'message' => 'nullable|string'
        ]);

        try {
            // 1. Trouver le paiement
            $payment = Payment::where('transaction_code', $validated['code_transaction'])
                ->first();

            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Paiement introuvable'
                ], 404);
            }

            // 2. Mettre à jour le statut du paiement
            $payment->update([
                'status' => $validated['statut'],
                'notification_date' => $validated['date_notification'],
                'notification_message' => $validated['message'] ?? ''
            ]);

            // 3. Mettre à jour la facture
            $invoice = $payment->invoice;
            
            if ($validated['statut'] === 'confirmed') {
                $invoice->update([
                    'status' => 'paid',
                    'paid_at' => now()
                ]);
                
                // Logique métier : débloquer l'accès étudiant, etc.
                $this->onPaymentConfirmed($invoice);
                
            } else {
                $invoice->update([
                    'status' => 'refused'
                ]);
                
                // Logique métier : notifier l'école, etc.
                $this->onPaymentRefused($invoice);
            }

            return response()->json([
                'success' => true,
                'message' => 'Notification reçue et traitée'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du traitement',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function onPaymentConfirmed($invoice)
    {
        // TODO: Votre logique métier
        // - Débloquer l'accès de l'étudiant
        // - Envoyer notification à l'école
        // - Générer reçu de paiement
        // etc.
    }

    private function onPaymentRefused($invoice)
    {
        // TODO: Votre logique métier
        // - Notifier l'école du refus
        // - Envoyer email/SMS
        // etc.
    }
}
```

### Routes (routes/api.php)

```php
<?php

use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\WebhookController;

Route::prefix('api')->group(function () {
    Route::post('/factures/recevoir', [InvoiceController::class, 'receiveInvoice']);
    Route::post('/webhooks/paiement', [WebhookController::class, 'handlePaymentNotification']);
});
```

---

## 🗄️ Structure de Base de Données Suggérée

### Table : invoices

```sql
CREATE TABLE invoices (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    external_reference VARCHAR(255) UNIQUE NOT NULL,
    school_name VARCHAR(255) NOT NULL,
    date DATE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    services JSON NOT NULL,
    status ENUM('pending', 'paid', 'refused') DEFAULT 'pending',
    paid_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Table : payments

```sql
CREATE TABLE payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    bank ENUM('bankily', 'sedad', 'masrivi') NOT NULL,
    transaction_code VARCHAR(255) UNIQUE NOT NULL,
    date TIMESTAMP NOT NULL,
    status ENUM('pending', 'confirmed', 'refused') DEFAULT 'pending',
    notification_date TIMESTAMP NULL,
    notification_message TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
);
```

---

## 🧪 Test de vos Endpoints

### Test 1 : Recevoir une facture

```bash
curl -X POST https://votre-ecole.com/api/factures/recevoir \
  -H "Content-Type: application/json" \
  -d '{
    "nom_ecole": "École Primaire Al-Azhar",
    "date": "2025-12-10",
    "montant": 50000,
    "services": ["Scolarité", "Cantine"],
    "reference": "INV-2025-001"
  }'
```

**Réponse attendue :**
```json
{
  "success": true,
  "montant_payement": 50000,
  "banque": "bankily",
  "code_transaction": "TXN-2025-ABC123",
  "date": "2025-12-10 14:30:00"
}
```

### Test 2 : Recevoir une notification

```bash
curl -X POST https://votre-ecole.com/api/webhooks/paiement \
  -H "Content-Type: application/json" \
  -d '{
    "statut": "confirmed",
    "code_transaction": "TXN-2025-ABC123",
    "montant": 50000,
    "reference_facture": "INV-2025-001",
    "date_notification": "2025-12-10 15:00:00",
    "message": "Paiement confirmé avec succès"
  }'
```

**Réponse attendue :**
```json
{
  "success": true,
  "message": "Notification reçue et traitée"
}
```

---

## 🔒 Sécurité (Recommandé)

### 1. Authentification par Token

Ajoutez un token secret partagé :

```php
// Dans votre middleware
public function handle($request, Closure $next)
{
    $token = $request->header('X-API-Token');
    
    if ($token !== config('app.api_secret_token')) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    
    return $next($request);
}
```

### 2. Validation de l'IP

Limitez les requêtes à notre IP serveur :

```php
$allowedIps = ['123.45.67.89']; // Notre IP serveur

if (!in_array($request->ip(), $allowedIps)) {
    abort(403, 'Access denied');
}
```

### 3. Signature des Webhooks

Vérifiez l'intégrité des webhooks :

```php
$payload = $request->getContent();
$signature = hash_hmac('sha256', $payload, config('app.webhook_secret'));

if ($signature !== $request->header('X-Webhook-Signature')) {
    abort(403, 'Invalid signature');
}
```

---

## 📝 Checklist d'Intégration

- [ ] **Créer endpoint de réception de factures** (`/api/factures/recevoir`)
- [ ] **Créer endpoint de webhook** (`/api/webhooks/paiement`)
- [ ] **Créer tables en base de données** (invoices, payments)
- [ ] **Générer codes de transaction uniques**
- [ ] **Tester réception de facture** (avec Postman ou curl)
- [ ] **Tester réception de webhook** (avec Postman ou curl)
- [ ] **Implémenter logique métier** (déblocage accès, notifications)
- [ ] **Configurer URLs dans notre système** (webhook_url, api_url)
- [ ] **Tester le flux complet** (création facture → confirmation → webhook)
- [ ] **Ajouter sécurité** (token, IP whitelist, signatures)
- [ ] **Monitoring et logs** (enregistrer toutes les requêtes)

---

## 🆘 Support et Questions

### Questions fréquentes

**Q: Que se passe-t-il si mon endpoint est down ?**  
R: Nous réessayons 3 fois avec délais exponentiels (1min, 5min, 15min)

**Q: Comment gérer les doublons de factures ?**  
R: Utilisez la `reference` comme clé unique dans votre base

**Q: Dois-je valider le montant reçu ?**  
R: Oui, vérifiez toujours que les montants correspondent

**Q: Format des dates ?**  
R: ISO 8601 : `Y-m-d` ou `Y-m-d H:i:s`

**Q: Timeout des requêtes ?**  
R: 30 secondes max, mais répondez en < 5 secondes si possible

---

## 📞 Contact

Pour toute question ou assistance :
- **Email** : support@api-facture.com
- **Documentation API** : Voir `README.md` et `QUICKSTART.md`
- **Tests** : Utilisez notre collection Postman fournie

---

**Bonne intégration ! 🚀**
