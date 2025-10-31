## Mon Miam Miam API — Documentation technique et rapport des modifications

Dernière mise à jour : 24 octobre 2025

Cette documentation résume de manière professionnelle les fonctionnalités implémentées, la structure du projet, les décisions techniques prises durant l'itération, la façon d'exécuter le projet et les tests, ainsi que les prochaines étapes recommandées.

### 1. Contexte du projet

Mon Miam Miam API est une API RESTful Laravel destinée à gérer un service de commande de repas (menus, panier, commandes), avec gestion utilisateur, promotions, parrainage, et paiements. Le projet utilise :

- Framework : Laravel
- Auth : Laravel Sanctum (API tokens)
- Permissions : spatie/laravel-permission
- Tests : PHPUnit (Feature + Unit)
- CI : GitHub Actions (workflow déjà présent pour exécuter `php artisan test`)

### 2. Fonctionnalités principales implémentées

Liste des fonctionnalités disponibles actuellement dans le code :

- Authentification : Inscription, connexion, déconnexion, réinitialisation de mot de passe.
- Utilisateurs : modèle `User` avec champs de fidélité et code de parrainage.
- Menus : modèle `MenuItem` et endpoints pour récupérer la carte.
- Panier : modèle `Cart`, ajouter/vider le panier.
- Commandes : création de commandes depuis le panier, stockage des `Order` et `OrderItem`.
- Promotions : modèle `Promotion`, application d'un code promo à une commande, logique pour limiter la remise au total.
- Parrainage / fidélité : attribution de points à l'inscription/commande et récompense du parrain sur la première commande.
- Paiements : modèle `Payment`, endpoints pour créer des paiements via l'API, et endpoint webhook public pour recevoir les notifications de paiement (création de `Payment`, mise à jour `order.payment_status` et dispatch d'un job de confirmation de commande).
- Tests : suites de tests Feature couvrant le flux d'inscription, commandes, promotions, parrainage et paiements.

### 3. Fichiers importants ajoutés / modifiés

- Modèles clés :
  - `app/Models/Payment.php` (nouveau)
  - `app/Models/Order.php` (HasFactory ajouté, fillable étendu)

- Contrôleurs :
  - `app/Http/Controllers/PaymentController.php` (store + webhook)
  - `app/Http/Controllers/OrderController.php` (gestion du panier, placeOrder, intégration promo et parrainage)

- Migrations :
  - `database/migrations/2025_10_21_133622_create_payments_table.php` (création table payments, colonnes provider_reference et metadata ajoutées)
  - `database/migrations/2025_10_21_132235_create_orders_table.php` (modifié : `payment_status` converti en string et défaut 'pending')
  - Autres migrations liées aux promotions, users, etc. (voir dossier `database/migrations`)

- Tests (Feature) ajoutés / mis à jour :
  - `tests/Feature/PaymentWebhookTest.php` (création paiement + webhook marquant la commande payée)
  - `tests/Feature/ReferralPromoTest.php` (parrainage + promos)
  - `tests/Feature/SmokeTest.php`, etc.

### 4. Décisions techniques et conventions adoptées

- Convention de statut de paiement :
  - Pour faciliter l'intégration des webhooks externes (souvent en anglais) et la logique serveur, nous avons standardisé `payment_status` sur des valeurs anglaises (`pending`, `paid`, `failed`, etc.). Cette convention est appliquée dans la DB, les contrôleurs et les tests.

- Conception des migrations :
  - Eviter les conflits de migrations et doublons : la duplication d'une migration `create_payments_table` a été supprimée. Les colonnes additionnelles (`provider_reference`, `metadata`) ont été consolidées dans la migration existante.
  - Les champs reçus via webhook sont favorisés comme `nullable` (p.ex. `payment_method`, `payment_date`) pour être tolérants envers des charges différentes selon le fournisseur.

- Sécurité du webhook :
  - Une validation basique par header `X-PAYMENT-TOKEN` est en place (utilise la variable d'environnement `PAYMENT_WEBHOOK_TOKEN`). Recommandation : remplacer rapidement par une signature HMAC ou une vérification propre au fournisseur pour la production.

### 5. Tests & CI

- Tests unitaires/feature : PHPUnit est configuré dans `phpunit.xml`. Les tests utilisent une base sqlite en mémoire en environnement `testing` (.env.testing).
- CI : le workflow GitHub Actions exécute `php artisan test`. Les nouveaux tests (payments, promotions, referrals) ont été ajoutés et la suite locale est verte.

### 6. Comment exécuter localement

Prérequis : PHP >= la version du projet, Composer, SQLite (ou autre DB configurée).

1) Installer les dépendances :

```powershell
cd C:\Users\DELL\Desktop\mon-miam-miam-api
composer install
```

2) Configurer l'environnement pour le développement / test :

- Copier `.env.example` → `.env` et configurer `APP_KEY`, `DB_*` etc.
- Un fichier `.env.testing` est inclus pour exécuter les tests (sqlite :memory:).

3) Lancer les migrations (en dev) :

```powershell
php artisan migrate
```

4) Lancer le serveur local :

```powershell
php artisan serve
```

5) Lancer la suite de tests :

```powershell
php artisan test
```

### 7. Variables d'environnement importantes

- `APP_KEY` — clé d'application Laravel
- `DB_CONNECTION`, `DB_DATABASE` — config base de données
- `MAIL_MAILER` — pour tests `array` est recommandé
- `PAYMENT_WEBHOOK_TOKEN` — token utilisé pour valider les webhooks (valeur par défaut dans les tests : `test_webhook_token`)

### 8. Liste des endpoints REST importants (résumé)

- POST /api/register — enregistrement
- POST /api/login — obtention token
- GET /api/menu — liste des menu items
- POST /api/cart — ajouter au panier
- POST /api/orders — valider une commande
- POST /api/payments — enregistrer un paiement (auth requis)
- POST /api/payments/webhook — webhook public pour notifications de paiement (valide `X-PAYMENT-TOKEN`)

Voir `routes/api.php` pour la liste complète.

### 9. Changelog des modifications majeures réalisées durant l'itération

- Ajout du modèle `Payment` et factory associée.
- Ajout et consolidation des colonnes `provider_reference` et `metadata` sur la table `payments`.
- Mise en place d'un endpoint webhook (`/api/payments/webhook`) qui :
  - vérifie le header `X-PAYMENT-TOKEN` ;
  - enregistre/cree un `Payment` ;
  - marque `order.payment_status` en `paid` si le statut du fournisseur indique une réussite ;
  - déclenche l'envoi d'une confirmation (job `SendOrderConfirmationJob`).
- Harmonisation des statuts de paiement en anglais (`pending`/`paid`/`failed`).
- Ajout de tests Feature pour couvrir le flux paiement + webhook.
- Nettoyage d'une migration dupliquée et stabilisation des migrations pour environnement de tests (sqlite :memory:).

### 10. Points d'amélioration / recommandations

1. Sécurité webhook : remplacer `X-PAYMENT-TOKEN` par une signature HMAC ; vérifier le fournisseur.
2. Validation des fournisseurs : normaliser et mapper les statuts entrés par le webhook vers la convention interne.
3. Limitation et suivi des codes promo : ajouter un compteur d'usage et une expiration côté DB.
4. Ajout d'API docs (OpenAPI/Swagger) pour décrire les endpoints et les schémas attendus.
5. Ajout d'une suite d'intégration continue plus avancée (checks de sécurité, phpcs, static analysis).


