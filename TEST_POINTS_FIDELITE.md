# Test du Système de Points de Fidélité

## Configuration Actuelle

- **Règle d'accumulation** : 1000 FCFA dépensés = 1 point gagné
- **Règle d'utilisation** : 15 points = 1000 FCFA de réduction
- **Minimum** : Vous devez avoir au moins 15 points pour utiliser la réduction

## Comment Tester

### Étape 1 : Vérifier vos points

1. Connectez-vous à votre compte étudiant
2. Allez dans votre tableau de bord
3. Vérifiez le nombre de points de fidélité que vous avez

### Étape 2 : Faire une commande avec des points

1. Ajoutez des plats à votre panier
2. Allez dans le panier (icône panier ou bouton "Voir le panier")
3. **Cochez la case "Utiliser mes points de fidélité"**
4. Le total doit diminuer de 1000 FCFA pour chaque tranche de 15 points utilisés
   - Exemple : Si vous avez 15 points → réduction de 1000 FCFA
   - Exemple : Si vous avez 30 points → réduction de 2000 FCFA
   - Exemple : Si vous avez 45 points → réduction de 3000 FCFA
5. Passez la commande

### Étape 3 : Vérifier que ça a fonctionné

1. **Vérifiez vos points** : Ils doivent avoir diminué du nombre de points utilisés
   - Si vous aviez 15 points et avez utilisé 15 points → vous devez avoir 0 point (plus les points gagnés sur la commande)
   
2. **Vérifiez le total de la commande** : Le montant doit avoir été réduit
   - Si votre panier valait 5000 FCFA et vous avez utilisé 15 points (1000 FCFA) → le total devrait être 4000 FCFA

3. **Vérifiez dans "Mes Commandes"** : La commande doit afficher :
   - Le montant total réduit
   - Les points utilisés (si applicable)

### Étape 4 : Vérifier les nouveaux points gagnés

1. **Calculez les points gagnés** :
   - Total AVANT réduction (sous-total des plats) ÷ 1000 = points gagnés
   - Exemple : Commande de 5000 FCFA = 5 points gagnés

2. **Vérifiez vos points finaux** :
   - Points initiaux - Points utilisés + Points gagnés = Points finaux
   - Exemple : 15 points - 15 points + 5 points = 5 points

## Exemple Concret

**Situation initiale** :
- Points de fidélité : 15 points
- Panier : 5000 FCFA

**Avec l'utilisation des points** :
- Réduction : 1000 FCFA (15 points utilisés)
- Total après réduction : 4000 FCFA
- Points gagnés : 5 points (5000 ÷ 1000)
- Points finaux : 5 points (15 - 15 + 5)

## Vérifications Techniques

Pour vérifier que le système fonctionne techniquement :

1. **Vérifier dans la base de données** :
```sql
SELECT id, user_id, total_amount, loyalty_points_used, points_discount, discount_amount 
FROM orders 
WHERE user_id = VOTRE_USER_ID 
ORDER BY created_at DESC 
LIMIT 1;
```

2. **Vérifier les points de l'utilisateur** :
```sql
SELECT id, name, email, loyalty_points 
FROM users 
WHERE id = VOTRE_USER_ID;
```

## Problèmes Possibles

### Les points ne sont pas déduits

✅ **Vérifiez** :
- Que vous avez coché la case "Utiliser mes points de fidélité" dans le panier
- Que vous avez au moins 15 points
- Que le total de la commande est supérieur à la réduction

### La réduction n'est pas appliquée

✅ **Vérifiez** :
- Que le paramètre `use_points: true` est envoyé au backend
- Vérifiez les logs Laravel pour voir les messages "Points de fidélité utilisés"
- Vérifiez que la migration a été exécutée : `php artisan migrate`

### Les points ne sont pas mis à jour

✅ **Vérifiez** :
- Actualisez votre page (F5) après la commande
- Vérifiez dans la base de données directement
- Vérifiez les logs Laravel pour "Points déduits" et "Points gagnés"

## Résumé du Fonctionnement

1. ✅ **Accumulation** : À chaque commande, vous gagnez 1 point par 1000 FCFA dépensés (basé sur le total AVANT réduction)

2. ✅ **Utilisation** : Vous pouvez utiliser vos points par tranches de 15 points pour obtenir 1000 FCFA de réduction

3. ✅ **Déduction** : Les points utilisés sont déduits de votre solde AVANT d'ajouter les nouveaux points

4. ✅ **Calcul** : 
   - Points gagnés = Total commande (avant réduction) ÷ 1000
   - Réduction = (Points utilisés ÷ 15) × 1000 FCFA
   - Total final = Total - Réduction points - Réduction promo

5. ✅ **Stockage** : Les points utilisés et la réduction sont enregistrés dans la table `orders` pour historique

