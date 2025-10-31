# 🔧 Scripts de Correction des Points de Parrainage

Deux scripts PHP ont été créés pour corriger manuellement les points de parrainage manquants.

## 📋 Scripts disponibles

### 1. `fix_referral_points.php` - Script général

**Description :** Script complet pour corriger tous les utilisateurs concernés ou un utilisateur spécifique.

**Utilisation :**

```bash
# Corriger tous les utilisateurs concernés
php fix_referral_points.php

# Corriger uniquement un utilisateur spécifique (par nom ou email)
php fix_referral_points.php guydudu

# Mode vérification uniquement (sans modification)
php fix_referral_points.php --check
```

**Fonctionnalités :**
- Trouve tous les utilisateurs avec un code de parrainage utilisé mais sans points crédités
- Peut cibler un utilisateur spécifique
- Mode vérification pour voir ce qui sera corrigé sans appliquer les changements
- Affiche un rapport détaillé de toutes les corrections

**Exemple de sortie :**
```
=== Script de correction des points de parrainage ===

👤 Utilisateur : guydudu (ID: 5)
   Email : guydudu@example.com
   Points actuels : 0
   ✅ Code de parrainage trouvé (Parrain: John Doe)
   📅 Date : 2024-10-21 10:30:00
   ⚠️  Points manquants : 10 points
   ✅ Points crédités : +10 points
   💰 Nouveau solde : 10 points

=== Résumé ===
📊 Utilisateurs analysés : 1
✅ Utilisateurs corrigés : 1

🎉 Correction terminée avec succès !
```

---

### 2. `fix_specific_user.php` - Script simple pour un utilisateur

**Description :** Script interactif simple pour corriger un seul utilisateur avec confirmation.

**Utilisation :**

```bash
# Par email
php fix_specific_user.php guydudu@example.com

# Par nom (partiel)
php fix_specific_user.php guydudu
```

**Fonctionnalités :**
- Recherche par email ou nom
- Demande confirmation avant d'appliquer les corrections
- Script interactif avec prompts

**Exemple d'utilisation :**
```
👤 Utilisateur trouvé : guydudu (ID: 5)
📧 Email : guydudu@example.com
💰 Points actuels : 0

✅ Code de parrainage trouvé (statut: en attente)
👥 Parrain : John Doe
📅 Date : 2024-10-21 10:30:00

⚠️  Points manquants : 10 points
   Voulez-vous créditer 10 points ? (y/n): y
✅ 10 points crédités avec succès !
💰 Nouveau solde : 10 points
✅ Référence conservée (statut: en attente)

🎉 Terminé !
```

---

## 🔍 Comment identifier les utilisateurs concernés

### Via SQL (Laravel Tinker)

```bash
php artisan tinker
```

```php
// Trouver les utilisateurs avec un referral mais sans points
\App\Models\User::whereHas('referralsReceived', function ($q) {
    $q->where('status', 'en attente');
})->where('loyalty_points', '<', 10)->get(['id', 'name', 'email', 'loyalty_points']);
```

### Via la base de données directe

```sql
-- Trouver les utilisateurs concernés
SELECT u.id, u.name, u.email, u.loyalty_points, r.status, r.referral_date
FROM users u
INNER JOIN referrals r ON r.referred_id = u.id
WHERE r.status = 'en attente'
  AND u.loyalty_points < 10;
```

---

## ⚠️ Notes importantes

1. **Sauvegarde recommandée :** Avant d'exécuter les scripts, faites une sauvegarde de votre base de données.

2. **Mode vérification :** Utilisez `--check` pour voir ce qui sera corrigé sans appliquer les changements.

3. **Points de parrainage :** 
   - L'inscription avec un code de parrainage crédite **10 points** à l'utilisateur qui s'inscrit
   - La première commande de l'utilisateur parrainé crédite **5 points** au parrain

4. **Logs :** Les scripts affichent des informations détaillées dans la console.

---

## 🔧 Résolution de problèmes

### Erreur "Class not found"
Assurez-vous d'exécuter les scripts depuis le répertoire racine du projet Laravel.

### Erreur "DB connection"
Vérifiez votre fichier `.env` et que la base de données est accessible.

### L'utilisateur n'est pas trouvé
Vérifiez que l'email ou le nom est correct. Le script recherche également avec `LIKE` pour les noms partiels.

---

## 📝 Exemples d'utilisation

### Exemple 1 : Corriger tous les utilisateurs
```bash
php fix_referral_points.php
```

### Exemple 2 : Vérifier d'abord ce qui sera corrigé
```bash
php fix_referral_points.php --check
```

### Exemple 3 : Corriger un utilisateur spécifique
```bash
php fix_referral_points.php guydudu
```

### Exemple 4 : Correction interactive simple
```bash
php fix_specific_user.php guydudu@example.com
```

---

## ✅ Après correction

Après avoir exécuté les scripts, vérifiez que les points ont bien été crédités :

```bash
php artisan tinker
```

```php
$user = \App\Models\User::where('email', 'guydudu@example.com')->first();
echo "Points: " . $user->loyalty_points;
```

Les utilisateurs pourront voir leurs points mis à jour dans leur dashboard après une actualisation.

