# ✅ Checklist de vérification du projet

## Avant de commencer

### 1. Vérifier que Composer a fini l'installation

```bash
cd C:\laragon\www\test_api_facture
ls -la vendor/laravel/framework
```

Si vous voyez des fichiers Laravel, c'est bon ✅

Sinon, attendre la fin de l'installation ou relancer :
```bash
composer install
```

---

## 2. Configuration de base

### ✅ Fichier .env
```bash
# Vérifier que .env existe
cat .env | grep DB_DATABASE
```

Devrait afficher : `DB_DATABASE=laravel` (à modifier en `api_facture`)

### ✅ Générer la clé
```bash
php artisan key:generate
```

---

## 3. Base de données

### ✅ Créer la BDD
```sql
CREATE DATABASE api_facture;
```

### ✅ Modifier .env
```env
DB_DATABASE=api_facture
DB_USERNAME=root
DB_PASSWORD=
```

### ✅ Lancer les migrations
```bash
php artisan migrate
```

### ✅ Insérer les données de test
```bash
php artisan db:seed
```

---

## 4. Vérifications

### ✅ Routes API
```bash
php artisan route:list --path=api
```

Devrait afficher 8 routes :
- POST /api/invoices
- GET /api/invoices
- GET /api/invoices/{invoice}
- GET /api/invoices/school/{school}
- GET /api/payments
- PUT /api/payments/{payment}/confirm
- PUT /api/payments/{payment}/refuse
- GET /api/payments/transaction/{code}

### ✅ Models
```bash
php artisan tinker
>>> School::count();
>>> exit
```

Devrait retourner : `3` (3 écoles)

---

## 5. Démarrer le serveur

```bash
php artisan serve
```

Devrait afficher :
```
INFO  Server running on [http://127.0.0.1:8000].
```

---

## 6. Test rapide

### Avec curl (Git Bash)
```bash
curl -X POST http://localhost:8000/api/invoices \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "nom_ecole": "École Primaire Al-Azhar",
    "date": "2025-12-10",
    "montant": 50000,
    "services": ["Scolarité", "Cantine"]
  }'
```

### Avec navigateur
Ouvrir : http://localhost:8000/api/invoices

---

## 7. Postman

1. Ouvrir Postman
2. Import → `postman_collection.json`
3. Tester "Créer une facture"
4. Vérifier la réponse

---

## ❌ Problèmes courants

### Erreur : "Class 'App\Models\...' not found"
```bash
composer dump-autoload
```

### Erreur : "SQLSTATE[HY000] [2002] Connection refused"
Vérifier que MySQL est démarré dans Laragon

### Erreur : "Base table or view not found"
```bash
php artisan migrate:fresh --seed
```

### Composer bloqué
```bash
composer clear-cache
composer install --no-scripts
composer dump-autoload
```

---

## ✅ Tout fonctionne si :

- [x] `php artisan route:list` affiche 8 routes API
- [x] `php artisan tinker` → `School::count()` retourne 3
- [x] `php artisan serve` démarre sans erreur
- [x] POST vers `/api/invoices` retourne un JSON avec payment
- [x] La base de données contient les 5 tables

---

## 🎉 Projet prêt !

Si tous les checks sont verts, votre système est opérationnel.

**Documentation complète :**
- README.md - Documentation de l'API
- QUICKSTART.md - Installation rapide
- GUIDE_ECOLE.md - Guide pour les écoles
- PROJECT_SUMMARY.md - Résumé du projet
