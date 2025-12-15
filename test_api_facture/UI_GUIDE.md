# 🎨 Interface Utilisateur - Guide de Démarrage

## ✅ Ce qui a été créé

### Interface Web Complète avec Livewire 3

**Pages disponibles :**
- 📊 **Dashboard** - Vue d'ensemble avec statistiques
- 📄 **Factures** - Liste et création de factures  
- 💳 **Paiements** - Gestion des paiements (confirmer/refuser)
- 🏫 **Écoles** - Liste des écoles partenaires

---

## 🚀 Démarrer l'interface

### 1. Lancer le serveur Laravel

```bash
cd C:\laragon\www\test_api_facture
php artisan serve
```

### 2. Ouvrir dans le navigateur

**URL** : http://localhost:8000

Vous serez redirigé automatiquement vers le **Dashboard** !

---

## 📱 Pages de l'interface

### Dashboard (Page d'accueil)
**URL** : http://localhost:8000/dashboard

**Affiche :**
- ✅ Total des factures
- 💰 Montant total
- 🏫 Nombre d'écoles actives
- ⏳ Paiements en attente
- ✅ Paiements confirmés
- ❌ Paiements refusés
- 📋 Dernières factures
- 💳 Derniers paiements

### Factures
**URL** : http://localhost:8000/factures

**Fonctionnalités :**
- Liste toutes les factures
- Recherche par référence ou école
- Voir les détails (montant, services, statut)
- Bouton "Nouvelle facture"

### Créer une Facture
**URL** : http://localhost:8000/factures/creer

**Formulaire :**
1. Sélectionner une école (dropdown)
2. Choisir la date
3. Entrer le montant
4. Ajouter des services (dynamique)
5. Cliquer sur "Créer la facture"

**Résultat :** Facture créée et envoyée automatiquement !

### Paiements
**URL** : http://localhost:8000/paiements

**Fonctionnalités :**
- Liste tous les paiements
- Filtrer par statut (pending, confirmed, refused)
- Recherche par code de transaction
- **Actions** :
  - ✅ Confirmer un paiement (bouton vert)
  - ❌ Refuser un paiement (bouton rouge)

**Important :** Quand vous confirmez ou refusez un paiement, le webhook est envoyé automatiquement à l'école !

### Écoles
**URL** : http://localhost:8000/ecoles

**Affiche :**
- Liste de toutes les écoles
- Nombre de factures par école
- Informations de contact
- Statut (active/inactive)

---

## 🎨 Design de l'interface

**Technologies :**
- **Livewire 3** - Interactivité en temps réel
- **Tailwind CSS** - Design moderne et responsive
- **Alpine.js** - Interactions JavaScript (inclus avec Livewire)

**Caractéristiques :**
- ✅ Design moderne et professionnel
- ✅ Responsive (mobile, tablet, desktop)
- ✅ Temps réel (pas de rechargement de page)
- ✅ Notifications de succès/erreur
- ✅ Recherche en direct
- ✅ Pagination automatique

---

## 💡 Exemple d'utilisation

### Créer une facture via l'interface

1. **Démarrer le serveur**
   ```bash
   php artisan serve
   ```

2. **Ouvrir le navigateur**
   - Aller sur http://localhost:8000

3. **Créer une facture**
   - Cliquer sur "Factures" dans le menu
   - Cliquer sur "+ Nouvelle facture"
   - Remplir le formulaire :
     - École : École Primaire Al-Azhar
     - Date : 2025-12-10
     - Montant : 50000
     - Services : Scolarité, Cantine
   - Cliquer sur "Créer la facture"

4. **Résultat**
   - Message de succès affiché
   - Facture visible dans la liste
   - Paiement créé automatiquement
   - Code de transaction généré

5. **Gérer le paiement**
   - Aller sur "Paiements"
   - Trouver le paiement (statut : En Attente)
   - Cliquer sur "✅ Confirmer" ou "❌ Refuser"
   - Webhook envoyé automatiquement !

---

## 🔄 Actions disponibles

### Sur les Factures
- ✅ Créer nouvelle facture
- ✅ Voir la liste
- ✅ Rechercher
- ✅ Voir les détails

### Sur les Paiements
- ✅ Voir la liste
- ✅ Filtrer par statut
- ✅ Rechercher par code
- ✅ **Confirmer** (envoie webhook)
- ✅ **Refuser** (envoie webhook)

### Sur les Écoles
- ✅ Voir la liste
- ✅ Voir le nombre de factures
- ✅ Rechercher

---

## 📊 Flux complet

```
1. Créer Facture (Interface)
   ↓
2. Facture enregistrée + Paiement créé
   ↓
3. Envoi à l'API de l'école (si configurée)
   ↓
4. Affichage dans "Paiements" (statut: pending)
   ↓
5. Confirmer/Refuser (bouton dans l'interface)
   ↓
6. Webhook envoyé automatiquement à l'école
   ↓
7. Notification de succès affichée
```

---

## 🎯 Navigation

**Menu principal** (en haut de chaque page) :
- Dashboard
- Factures
- Paiements
- Écoles

Cliquez sur n'importe quel élément pour naviguer !

---

## ⚡ Fonctionnalités en temps réel

Grâce à Livewire, l'interface se met à jour **sans recharger la page** :

- ✅ Recherche instantanée
- ✅ Filtrage en direct
- ✅ Pagination AJAX
- ✅ Messages flash
- ✅ Validation en temps réel

---

## 🎨 Personnalisation

### Modifier les couleurs

Le fichier `resources/views/components/layout.blade.php` utilise Tailwind CSS.

Couleurs actuelles :
- Primaire : `indigo-600`
- Succès : `green-600`
- Erreur : `red-600`  
- Attention : `yellow-600`

### Ajouter des fonctionnalités

1. Créer un nouveau composant Livewire :
   ```bash
   php artisan make:livewire MonComposant
   ```

2. Utiliser dans une vue :
   ```blade
   @livewire('mon-composant')
   ```

---

## 🐛 Dépannage

### Erreur : "Target class does not exist"
```bash
php artisan optimize:clear
composer dump-autoload
```

### Interface ne s'affiche pas
```bash
php artisan view:clear
php artisan route:clear
```

### Tailwind ne fonctionne pas
Le CDN Tailwind est déjà inclus dans le layout, aucune configuration nécessaire !

---

## ✅ Checklist

- [ ] Serveur démarré (`php artisan serve`)
- [ ] Naviguer vers http://localhost:8000
- [ ] Dashboard s'affiche
- [ ] Créer une facture de test
- [ ] Confirmer un paiement
- [ ] Vérifier le webhook (logs)

---

## 🎉 C'est prêt !

Vous avez maintenant une **interface web complète** pour gérer vos factures et paiements !

**Profitez-en ! 🚀**
