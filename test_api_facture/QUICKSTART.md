# 🚀 Guide de Démarrage Rapide

## Installation en 5 minutes

### Étape 1 : Configuration de la base de données

1. Ouvrir **HeidiSQL** ou **phpMyAdmin**
2. Créer la base de données :
   ```sql
   CREATE DATABASE api_facture CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

### Étape 2 : Configuration de l'environnement

1. Copier le fichier `.env.example` vers `.env`
2. Modifier ces lignes dans `.env` :
   ```env
   DB_DATABASE=api_facture
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### Étape 3 : Installer et initialiser

Ouvrir le terminal dans **Laragon Terminal** et exécuter :

```bash
cd C:\laragon\www\test_api_facture

# Générer la clé de l'application
php artisan key:generate

# Créer les tables
php artisan migrate

# Insérer les données de test (3 écoles)
php artisan db:seed

# Démarrer le serveur
php artisan serve
```

✅ **Votre API est maintenant accessible sur : http://localhost:8000**

---

## 🧪 Tester rapidement avec Postman

### 1. Importer la collection

1. Ouvrir **Postman**
2. Cliquer sur **Import**
3. Sélectionner le fichier `postman_collection.json`

### 2. Créer votre première facture

**Requête :** POST `http://localhost:8000/api/invoices`

**Body (JSON) :**
```json
{
  "nom_ecole": "École Primaire Al-Azhar",
  "date": "2025-12-10",
  "montant": 50000,
  "services": ["Scolarité", "Cantine"]
}
```

**Résultat :** Vous recevrez un `payment` avec un `code_transaction` unique !

### 3. Confirmer le paiement

Copier l'`id` du payment reçu (ex: 1)

**Requête :** PUT `http://localhost:8000/api/payments/1/confirm`

**Body (JSON) :**
```json
{
  "status": "confirmed"
}
```

**Résultat :** Le webhook sera automatiquement envoyé à l'école ! 🎉

---

## 📊 Vérifier les données

### Avec Tinker (console Laravel)

```bash
php artisan tinker

# Voir toutes les écoles
>>> School::all();

# Voir toutes les factures
>>> Invoice::with('payment')->get();

# Voir un paiement spécifique
>>> Payment::find(1);

# Voir les notifications envoyées
>>> PaymentNotification::all();
```

### Avec la base de données

Ouvrir **HeidiSQL** et consulter les tables :
- `schools` : Les écoles enregistrées
- `invoices` : Les factures créées
- `payments` : Les paiements
- `payment_notifications` : Les webhooks envoyés

---

## 🔍 Routes disponibles

Voir toutes les routes :
```bash
php artisan route:list
```

Principales routes :
```
POST   /api/invoices              # Créer une facture
GET    /api/invoices              # Lister les factures
GET    /api/invoices/{id}         # Détails d'une facture
PUT    /api/payments/{id}/confirm # Confirmer un paiement
PUT    /api/payments/{id}/refuse  # Refuser un paiement
GET    /api/payments/transaction/{code} # Chercher par code
```

---

## ⚡ Commandes utiles

```bash
# Voir les logs en temps réel
tail -f storage/logs/laravel.log

# Nettoyer le cache
php artisan optimize:clear

# Réinitialiser la BDD (⚠️ efface tout)
php artisan migrate:fresh --seed

# Créer une nouvelle école
php artisan tinker
>>> School::create(['nom_ecole' => 'Mon École', 'is_active' => true]);
```

---

## 🏫 Pour tester le système complet

### Scénario réel

1. **Créer une facture** pour "École Primaire Al-Azhar"
2. L'API génère automatiquement :
   - Une référence de facture : `INV-2025-001`
   - Un code de transaction : `TRX-ABC123...`
   - Une banque aléatoire : `bankily`, `sedad` ou `masrivi`
3. **Confirmer le paiement**
4. Le système envoie automatiquement un webhook à l'école
5. Consulter `payment_notifications` pour voir le statut d'envoi

---

## ❗ Problèmes courants

### Erreur : "SQLSTATE[HY000] [1045] Access denied"
➡️ Vérifier `DB_USERNAME` et `DB_PASSWORD` dans `.env`

### Erreur : "Base table or view not found"
➡️ Exécuter : `php artisan migrate`

### Erreur : "Class 'App\Models\...' not found"
➡️ Exécuter : `composer dump-autoload`

### Les webhooks ne s'envoient pas
➡️ Vérifier que l'école a un `webhook_url` dans la table `schools`

---

## 🎯 Prochaines étapes

- [ ] Ajouter l'authentification avec **Laravel Sanctum**
- [ ] Créer une interface admin avec **Livewire**
- [ ] Déployer sur un serveur de production
- [ ] Intégrer les vraies APIs des banques

---

**Bon développement ! 🚀**
