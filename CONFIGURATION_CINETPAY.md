# Configuration CinetPay - Guide Complet

## 🔑 Ce dont vous avez besoin

Pour utiliser CinetPay, vous devez disposer de **3 identifiants** essentiels :

### 1. **SITE_ID** (Site ID)
- C'est l'identifiant unique de votre site marchand sur CinetPay
- Vous le trouvez dans votre interface d'administration CinetPay

### 2. **API_KEY** (Clé API)
- C'est votre clé d'API pour authentifier vos requêtes
- Vous la trouvez dans votre interface d'administration CinetPay

### 3. **SECRET_KEY** (Clé Secrète)
- C'est votre clé secrète pour sécuriser les webhooks
- Vous la trouvez dans votre interface d'administration CinetPay

## 📋 Comment obtenir ces identifiants

### Étape 1 : Créer un compte CinetPay
1. Allez sur [https://cinetpay.com/](https://cinetpay.com/)
2. Cliquez sur "Créer un compte" ou "S'inscrire"
3. Remplissez le formulaire d'inscription
4. Activez votre compte (vérifiez votre email)

### Étape 2 : Créer un service marchand
1. Connectez-vous à votre compte CinetPay
2. Allez dans la section "Mes Services" ou "Dashboard"
3. Cliquez sur "Créer un nouveau service" ou "Ajouter un service"
4. Remplissez les informations de votre service (nom, description, etc.)
5. Validez la création du service

### Étape 3 : Récupérer vos identifiants
1. Dans votre interface CinetPay, allez dans "Paramètres" ou "Configuration"
2. Section "API" ou "Intégration"
3. Vous trouverez :
   - **Site ID** : Un nombre (ex: `123456`)
   - **API Key** : Une chaîne de caractères longue (ex: `xxxxxxxxxxxxxxxxxxxxx`)
   - **Secret Key** : Une autre chaîne de caractères longue (ex: `yyyyyyyyyyyyyyyyyyyyy`)

⚠️ **IMPORTANT** : 
- Conservez ces identifiants en sécurité
- Ne les partagez jamais publiquement
- Le Secret Key est particulièrement sensible

## ⚙️ Configuration dans votre application

### Étape 1 : Configurer le fichier `.env`

Ouvrez votre fichier `.env` à la racine du projet et ajoutez :

```env
# Configuration CinetPay
CINETPAY_SITE_ID=votre_site_id_ici
CINETPAY_API_KEY=votre_api_key_ici
CINETPAY_SECRET_KEY=votre_secret_key_ici
```

**Exemple** :
```env
CINETPAY_SITE_ID=123456
CINETPAY_API_KEY=sk_live_xxxxxxxxxxxxxxxxxxxxx
CINETPAY_SECRET_KEY=secret_yyyyyyyyyyyyyyyyyyyyy
```

### Étape 2 : Vérifier la configuration

Après avoir ajouté les identifiants dans le `.env`, vérifiez que tout fonctionne en testant une transaction.

## 🔍 Vérification de la configuration actuelle

Pour vérifier si vos identifiants sont correctement configurés, vous pouvez :

1. Vérifier le fichier `.env` contient bien les 3 variables
2. Tester une transaction en mode test (si disponible sur CinetPay)
3. Consulter les logs de l'application en cas d'erreur

## 🐛 Résolution des problèmes courants

### Erreur : "API Key invalide"
- Vérifiez que `CINETPAY_API_KEY` est correctement copié dans le `.env`
- Assurez-vous qu'il n'y a pas d'espaces avant/après la valeur
- Vérifiez que vous utilisez la bonne API Key (test vs production)

### Erreur : "Site ID invalide"
- Vérifiez que `CINETPAY_SITE_ID` correspond à votre Site ID
- Assurez-vous que c'est un nombre (pas de guillemets)

### Erreur : "Webhook non autorisé"
- Vérifiez que `CINETPAY_SECRET_KEY` est correct
- Vérifiez que les URLs de webhook sont correctement configurées dans CinetPay

## 📞 Support

Si vous avez des problèmes :
- Documentation CinetPay : [https://docs.cinetpay.com/](https://docs.cinetpay.com/)
- Support CinetPay : support@cinetpay.com
- Site web : [https://cinetpay.com/](https://cinetpay.com/)

