# ⚠️ CORRECTION URGENTE - DrimApp

## Problème détecté

Actuellement, DrimApp répond avec :
```json
{
    "success": true,
    "message": "Facture reçue avec succès",
    "reference": "INV-2025-003"
}
```

**MAIS il manque les informations de paiement !**

---

## ✅ Correction à faire dans DrimApp

Dans le contrôleur `FactureApiController.php`, ligne où vous retournez la réponse, **vous devez inclure les infos du paiement** :

### Code INCORRECT (actuel) :
```php
return response()->json([
    'success' => true,
    'message' => 'Facture reçue avec succès',
    'reference' => $validated['reference']
], 200);
```

### Code CORRECT (à utiliser) :
```php
// Après avoir créé le paiement
$paiement = Paiement::create([
    'facture_id' => $facture->id,
    'montant_payement' => $validated['montant'],
    'banque' => ['bankily', 'sedad', 'masrivi'][rand(0, 2)],
    'code_transaction' => 'TXN-' . date('Y') . '-' . strtoupper(Str::random(6)),
    'date' => now(),
    'statut' => 'en_attente'
]);

// RETOURNER LES INFOS DU PAIEMENT
return response()->json([
    'success' => true,
    'montant_payement' => $paiement->montant_payement,  // ✅ AJOUTER
    'banque' => $paiement->banque,                      // ✅ AJOUTER
    'code_transaction' => $paiement->code_transaction,  // ✅ AJOUTER
    'date' => $paiement->date->format('Y-m-d H:i:s')   // ✅ AJOUTER
], 200);
```

---

## 📝 Code complet corrigé pour DrimApp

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
        \Log::info('📨 Facture reçue depuis API externe', $request->all());
        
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
                'banque' => ['bankily', 'sedad', 'masrivi'][rand(0, 2)],
                'code_transaction' => 'TXN-' . date('Y') . '-' . strtoupper(Str::random(6)),
                'date' => now(),
                'statut' => 'en_attente'
            ]);

            \Log::info('✅ Facture et paiement créés', [
                'facture_id' => $facture->id,
                'code_transaction' => $paiement->code_transaction
            ]);

            // 3. ⚠️ IMPORTANT : Retourner les infos du paiement
            return response()->json([
                'success' => true,
                'montant_payement' => $paiement->montant_payement,
                'banque' => $paiement->banque,
                'code_transaction' => $paiement->code_transaction,
                'date' => $paiement->date->format('Y-m-d H:i:s')
            ], 200);

        } catch (\Exception $e) {
            \Log::error('❌ Erreur création facture', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
```

---

## 🧪 Test après correction

Une fois corrigé dans DrimApp, testez :

```bash
curl -X POST http://drimapp.test/api/factures/recevoir \
  -H "Content-Type: application/json" \
  -d '{
    "nom_ecole": "École Test",
    "date": "2025-12-15",
    "montant": 5000,
    "services": ["Test"],
    "reference": "TEST-CORRECT"
}'
```

**Vous devriez recevoir :**
```json
{
    "success": true,
    "montant_payement": 5000,
    "banque": "bankily",
    "code_transaction": "TXN-2025-XYZ123",
    "date": "2025-12-15 10:30:00"
}
```

---

## ✅ Vérification

Après correction et création d'une nouvelle facture depuis l'interface, vérifiez :

```sql
-- Dans test_api_facture
SELECT * FROM payments ORDER BY id DESC LIMIT 1;
```

Vous devriez voir le paiement avec :
- `code_transaction` = celui généré par DrimApp
- `banque` = bankily/sedad/masrivi
- `montant_payement` = montant de la facture
- `statut` = 'pending'

---

## 📋 Checklist

- [ ] Modifier `FactureApiController.php` dans DrimApp
- [ ] Ajouter les 4 champs dans la réponse JSON
- [ ] Tester avec curl
- [ ] Créer une facture depuis l'interface
- [ ] Vérifier que le paiement apparaît dans la table `payments`
- [ ] Vérifier les logs dans `api_logs`

**Une fois corrigé, le flux complet fonctionnera ! 🚀**
