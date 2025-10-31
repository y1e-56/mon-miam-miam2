# Identifiants CinetPay à ajouter dans le fichier `.env`

## 🚀 Si vous n'avez pas encore de compte CinetPay

**➡️ Consultez d'abord le fichier `CREER_COMPTE_CINETPAY.md` pour créer votre compte étape par étape !**

## 📋 Les 3 identifiants nécessaires

Pour que le paiement en ligne fonctionne avec CinetPay, vous devez ajouter **exactement ces 3 lignes** dans votre fichier `.env` :

```env
CINETPAY_SITE_ID=votre_site_id
CINETPAY_API_KEY=votre_api_key
CINETPAY_SECRET_KEY=votre_secret_key
```

## 🔍 Où trouver ces identifiants dans CinetPay

### Étape 1 : Se connecter à CinetPay
1. Allez sur https://cinetpay.com/
2. Cliquez sur "Se connecter" ou "Connexion"
3. Entrez votre email et mot de passe

### Étape 2 : Accéder à vos paramètres API
Une fois connecté :
1. Cliquez sur votre **nom d'utilisateur** (en haut à droite)
2. Allez dans **"Paramètres"** ou **"Configuration"**
3. Ou allez directement dans **"Intégration"** ou **"API"**

### Étape 3 : Trouver vos identifiants
Vous devriez voir une section avec :

#### 1️⃣ **SITE_ID** (Site ID)
- **Où le trouver** : Dans la section "Informations du service" ou "Détails du service"
- **Format** : C'est un **nombre** (ex: `123456` ou `456789`)
- **Exemple** : `CINETPAY_SITE_ID=123456`

#### 2️⃣ **API_KEY** (Clé API / API Key)
- **Où le trouver** : Dans la section "Clés API" ou "Credentials API"
- **Format** : C'est une **chaîne de caractères longue** qui commence souvent par `sk_` ou `api_` (ex: `sk_live_xxxxxxxxxxxxx` ou `api_xxxxxxxxxxxxx`)
- **Exemple** : `CINETPAY_API_KEY=sk_live_abcdef1234567890`

#### 3️⃣ **SECRET_KEY** (Clé Secrète / Secret Key)
- **Où le trouver** : Dans la même section que l'API Key, parfois appelée "Secret" ou "Clé secrète"
- **Format** : C'est une **chaîne de caractères longue** (ex: `secret_xxxxxxxxxxxxx`)
- **Exemple** : `CINETPAY_SECRET_KEY=secret_abcdef1234567890`

## 📝 Exemple complet dans votre `.env`

Voici à quoi devrait ressembler votre configuration dans le fichier `.env` :

```env
# Configuration CinetPay - Paiement en ligne
CINETPAY_SITE_ID=123456
CINETPAY_API_KEY=sk_live_abcdef1234567890xyz
CINETPAY_SECRET_KEY=secret_abcdef1234567890xyz
```

⚠️ **ATTENTION** :
- Remplacez les valeurs d'exemple par **vos vrais identifiants** de CinetPay
- Ne mettez **PAS d'espaces** avant ou après le `=`
- Ne mettez **PAS de guillemets** autour des valeurs
- Ces identifiants sont **sensibles**, ne les partagez jamais

## ✅ Vérifier que c'est correct

Après avoir ajouté vos identifiants dans le `.env`, vous pouvez vérifier :

1. **Vider le cache** : Exécutez `php artisan config:clear`
2. **Vérifier** : Exécutez `php artisan tinker` puis tapez `env('CINETPAY_SITE_ID')`

Si vous voyez vos identifiants (et non `test_site_id`), c'est que c'est bien configuré !

## 🆘 Si vous ne trouvez pas ces identifiants

Si vous ne voyez pas ces identifiants dans votre interface CinetPay :

1. **Vérifiez que vous avez créé un service marchand** :
   - Allez dans "Mes Services"
   - Si aucun service n'existe, cliquez sur "Créer un service"
   - Remplissez le formulaire et validez

2. **Vérifiez que votre compte est activé** :
   - Vérifiez votre email pour un message de confirmation
   - Contactez le support CinetPay si nécessaire

3. **Contactez le support CinetPay** :
   - Email : support@cinetpay.com
   - Ils peuvent vous aider à trouver vos identifiants ou créer un service si nécessaire

## 📍 Emplacement du fichier `.env`

Le fichier `.env` se trouve **à la racine de votre projet Laravel** :
```
mon-miam-miam-api/
├── .env          ← ICI (ce fichier)
├── app/
├── routes/
└── ...
```

## 🔒 Sécurité

- ❌ **Ne jamais** commit le fichier `.env` dans Git
- ✅ Le fichier `.env` est déjà dans `.gitignore` normalement
- ✅ Utilisez des identifiants différents pour le développement et la production

