# 🔄 Flux de Communication API Factures

## Vue d'ensemble

```
[Système API]  ──1──>  [DrimApp]  ──2──>  [Système API]  ──3──>  [DrimApp]
   Facture              Paiement           Confirmation
```

---

## 📤 REQUÊTE 1 : Envoi de Facture

**Direction :** Système API → DrimApp  
**Déclencheur :** Création d'une facture via l'interface web  
**URL :** `http://drimapp.test/api/factures/recevoir`  
**Méthode :** `POST`

### Requête envoyée :

```json
{
    "nom_ecole": "École Primaire Al-Azhar",
    "date": "2025-12-10",
    "montant": 50000,
    "services": ["Scolarité", "Cantine", "Transport"],
    "reference": "INV-2025-001"
}
```

### Headers :
```
Content-Type: application/json
Accept: application/json
X-API-Key: [optionnel]
```

### cURL exemple :
```bash
curl -X POST http://drimapp.test/api/factures/recevoir \
  -H "Content-Type: application/json" \
  -d '{
    "nom_ecole": "École Primaire Al-Azhar",
    "date": "2025-12-10",
    "montant": 50000,
    "services": ["Scolarité", "Cantine", "Transport"],
    "reference": "INV-2025-001"
}'
```

---

## 📥 RÉPONSE 1 : Informations de Paiement

**Direction :** DrimApp → Système API  
**Action :** DrimApp reçoit la facture, crée un paiement et répond

### Réponse attendue de DrimApp :

```json
{
    "success": true,
    "montant_payement": 50000,
    "banque": "bankily",
    "code_transaction": "TXN-2025-ABC123",
    "date": "2025-12-10 14:30:00"
}
```

### Valeurs possibles pour `banque` :
- `"bankily"`
- `"sedad"`
- `"masrivi"`

### Code DrimApp pour répondre :

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Facture;
use App\Models\Paiement;
use Illuminate\Support\Str;

class FactureApiController extends Controller
{
    public function receiveFromAPI(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'nom_ecole' => 'required|string',
            'date' => 'required|date',
            'montant' => 'required|numeric',
            'services' => 'required|array',
            'reference' => 'required|string'
        ]);

        try {
            // 1. Créer la facture
            $facture = Facture::create([
                'reference_externe' => $validated['reference'],
                'ecole_nom' => $validated['nom_ecole'],
                'date' => $validated['date'],
                'montant' => $validated['montant'],
                'services' => json_encode($validated['services']),
                'statut' => 'en_attente'
            ]);

            // 2. Créer le paiement avec code transaction unique
            $paiement = Paiement::create([
                'facture_id' => $facture->id,
                'montant_payement' => $validated['montant'],
                'banque' => ['bankily', 'sedad', 'masrivi'][rand(0, 2)], // Choisir aléatoirement
                'code_transaction' => 'TXN-' . date('Y') . '-' . strtoupper(Str::random(6)),
                'date' => now(),
                'statut' => 'en_attente'
            ]);

            // 3. Répondre avec les infos de paiement
            return response()->json([
                'success' => true,
                'montant_payement' => $paiement->montant_payement,
                'banque' => $paiement->banque,
                'code_transaction' => $paiement->code_transaction,
                'date' => $paiement->date->format('Y-m-d H:i:s')
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
```

---

## 📤 REQUÊTE 2 : Confirmation/Refus du Paiement

**Direction :** Système API → DrimApp  
**Déclencheur :** Utilisateur confirme ou refuse un paiement via l'interface  
**URL :** `http://drimapp.test/api/webhooks/paiement`  
**Méthode :** `POST`

### A. Paiement CONFIRMÉ ✅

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

### B. Paiement REFUSÉ ❌

```json
{
    "statut": "refused",
    "code_transaction": "TXN-2025-ABC123",
    "montant": 50000,
    "reference_facture": "INV-2025-001",
    "date_notification": "2025-12-10 15:00:00",
    "message": "Paiement refusé"
}
```

### cURL exemple (confirmé) :
```bash
curl -X POST http://drimapp.test/api/webhooks/paiement \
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

---

## 📥 RÉPONSE 2 : Accusé de Réception

**Direction :** DrimApp → Système API  
**Action :** DrimApp met à jour le statut et confirme la réception

### Réponse attendue de DrimApp :

```json
{
    "success": true,
    "message": "Notification traitée avec succès"
}
```

### Code DrimApp pour traiter :

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Facture;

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
            'date_notification' => 'required|string',
            'message' => 'nullable|string'
        ]);

        try {
            // 1. Trouver le paiement par code transaction
            $paiement = Paiement::where('code_transaction', $validated['code_transaction'])
                ->firstOrFail();

            // 2. Mettre à jour le paiement
            $paiement->update([
                'statut' => $validated['statut'] === 'confirmed' ? 'confirme' : 'refuse',
                'date_notification' => $validated['date_notification']
            ]);

            // 3. Mettre à jour la facture
            $facture = $paiement->facture;
            
            if ($validated['statut'] === 'confirmed') {
                // Paiement confirmé ✅
                $facture->update([
                    'statut' => 'payee',
                    'date_paiement' => now()
                ]);
                
                \Log::info('✅ Paiement confirmé', [
                    'code_transaction' => $validated['code_transaction']
                ]);
                
            } else {
                // Paiement refusé ❌
                $facture->update([
                    'statut' => 'refusee'
                ]);
                
                \Log::warning('❌ Paiement refusé', [
                    'code_transaction' => $validated['code_transaction']
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Notification traitée avec succès'
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Erreur webhook', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
```

---

## 🔄 Flux Complet Illustré

```
┌─────────────────────────────────────────────────────────────┐
│  ÉTAPE 1 : Création de facture                              │
│  (Vous sur http://test_api_facture.test)                   │
└─────────────────────────────────────────────────────────────┘
                          │
                          │ POST /api/factures/recevoir
                          │ {nom_ecole, date, montant, services}
                          ▼
┌─────────────────────────────────────────────────────────────┐
│  ÉTAPE 2 : DrimApp reçoit et crée paiement                 │
│  - Enregistre facture                                       │
│  - Génère code_transaction: TXN-2025-ABC123                │
│  - Choisit banque: bankily                                  │
└─────────────────────────────────────────────────────────────┘
                          │
                          │ RESPONSE 200 OK
                          │ {montant_payement, banque, code_transaction, date}
                          ▼
┌─────────────────────────────────────────────────────────────┐
│  ÉTAPE 3 : Système API enregistre le paiement              │
│  - Crée Payment avec infos reçues                          │
│  - Statut: pending                                          │
│  - Affiche dans l'interface                                │
└─────────────────────────────────────────────────────────────┘
                          │
                          │ Utilisateur clique sur
                          │ [✅ Confirmer] ou [❌ Refuser]
                          ▼
┌─────────────────────────────────────────────────────────────┐
│  ÉTAPE 4 : Envoi webhook de confirmation/refus             │
│  POST /api/webhooks/paiement                               │
│  {statut: "confirmed", code_transaction: "TXN-2025-ABC123"}│
└─────────────────────────────────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────┐
│  ÉTAPE 5 : DrimApp met à jour                              │
│  - Trouve paiement par code_transaction                     │
│  - Met à jour statut: confirmé/refusé                       │
│  - Met à jour facture: payée/refusée                        │
└─────────────────────────────────────────────────────────────┘
                          │
                          │ RESPONSE 200 OK
                          │ {success: true}
                          ▼
┌─────────────────────────────────────────────────────────────┐
│  ÉTAPE 6 : Système API enregistre la confirmation          │
│  - Paiement marqué comme confirmed/refused                  │
│  - Facture marquée comme paid/refused                       │
│  - Webhook enregistré dans payment_notifications           │
└─────────────────────────────────────────────────────────────┘
```

---

## 📋 Routes à créer dans DrimApp

```php
// Dans DrimApp: routes/api.php

use App\Http\Controllers\Api\FactureApiController;
use App\Http\Controllers\Api\WebhookController;

Route::post('/factures/recevoir', [FactureApiController::class, 'receiveFromAPI']);
Route::post('/webhooks/paiement', [WebhookController::class, 'handlePaymentNotification']);
```

---

## 🧪 Tests Complets

### Test 1 : Envoyer une facture
```bash
curl -X POST http://drimapp.test/api/factures/recevoir \
  -H "Content-Type: application/json" \
  -d '{
    "nom_ecole": "École Test",
    "date": "2025-12-10",
    "montant": 10000,
    "services": ["Test"],
    "reference": "TEST-001"
}'
```

**Réponse attendue :**
```json
{
    "success": true,
    "montant_payement": 10000,
    "banque": "bankily",
    "code_transaction": "TXN-2025-XYZ789",
    "date": "2025-12-10 14:30:00"
}
```

### Test 2 : Confirmer le paiement
```bash
curl -X POST http://drimapp.test/api/webhooks/paiement \
  -H "Content-Type: application/json" \
  -d '{
    "statut": "confirmed",
    "code_transaction": "TXN-2025-XYZ789",
    "montant": 10000,
    "reference_facture": "TEST-001",
    "date_notification": "2025-12-10 15:00:00",
    "message": "Test confirmation"
}'
```

**Réponse attendue :**
```json
{
    "success": true,
    "message": "Notification traitée avec succès"
}
```

---

## ✅ Récapitulatif

| Étape | Direction | URL | Données Envoyées | Données Reçues |
|-------|-----------|-----|------------------|----------------|
| **1** | API → DrimApp | `/api/factures/recevoir` | nom_ecole, date, montant, services, reference | montant_payement, banque, code_transaction, date |
| **2** | API → DrimApp | `/api/webhooks/paiement` | statut, code_transaction, montant, reference_facture | success, message |

**C'est tout ! Simple et clair.** 🚀
