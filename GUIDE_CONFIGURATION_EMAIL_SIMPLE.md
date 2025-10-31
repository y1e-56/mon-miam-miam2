# Guide de Configuration Email - Instructions Simples

## 📧 Configuration Email pour la Réinitialisation de Mot de Passe

### Étape 1 : Ouvrir le fichier `.env`

Ouvrez le fichier `.env` à la racine de votre projet Laravel.

### Étape 2 : Trouver et modifier les lignes MAIL

Cherchez les lignes qui commencent par `MAIL_` et modifiez-les comme suit :

```env
MAIL_MAILER=smtp
```
✅ **Ne changez pas** - Gardez `smtp`

---

```env
MAIL_HOST=smtp.gmail.com
```
✅ **Ne changez pas** si vous utilisez Gmail
- Pour Gmail : `smtp.gmail.com`
- Pour un autre service, consultez leur documentation

---

```env
MAIL_PORT=587
```
✅ **Ne changez pas** - Port standard pour TLS

---

```env
MAIL_USERNAME=votre-email@gmail.com
```
✅ **À REMPLACER** : Mettez **VOTRE adresse email Gmail**
- Exemple : `monemail@gmail.com`
- ⚠️ Utilisez l'email **complet** avec `@gmail.com`

---

```env
MAIL_PASSWORD=votre-mot-de-passe-app
```
✅ **À REMPLACER** : Mettez **VOTRE mot de passe d'application Gmail**
- ⚠️ **IMPORTANT** : Ce n'est **PAS** votre mot de passe Gmail normal
- Vous devez créer un **mot de passe d'application** (voir ci-dessous)

---

```env
MAIL_ENCRYPTION=tls
```
✅ **Ne changez pas** - Gardez `tls`

---

```env
MAIL_FROM_ADDRESS=votre-email@gmail.com
```
✅ **À REMPLACER** : Mettez **LE MÊME email** que dans `MAIL_USERNAME`
- Exemple : `monemail@gmail.com`

---

```env
MAIL_FROM_NAME="Mon Miam Miam"
```
✅ **Vous pouvez modifier** : Le nom qui apparaîtra dans l'email
- Exemple : `"Mon Miam Miam"` ou `"Restaurant Mon Miam Miam"`

---

```env
FRONTEND_URL=http://localhost:3000
```
✅ **À vérifier** : L'URL de votre application frontend
- Si votre frontend tourne sur un autre port, modifiez-le
- Exemple : `http://localhost:5173` pour Vite
- En production : `https://votre-domaine.com`

---

## 🔑 Comment créer un Mot de Passe d'Application Gmail

### Étapes détaillées :

1. **Allez sur votre compte Google** :
   - Ouvrez : https://myaccount.google.com/security

2. **Activez la vérification en deux étapes** (si pas déjà fait) :
   - Cliquez sur "Vérification en deux étapes"
   - Suivez les instructions pour l'activer
   - ⚠️ Cette étape est **obligatoire** pour créer un mot de passe d'application

3. **Créez un mot de passe d'application** :
   - Allez sur : https://myaccount.google.com/apppasswords
   - Ou : https://myaccount.google.com → Sécurité → Mots de passe des applications
   - Sélectionnez "Mail" comme application
   - Sélectionnez "Autre (Nom personnalisé)" comme appareil
   - Tapez : "Mon Miam Miam Laravel"
   - Cliquez sur "Générer"

4. **Copiez le mot de passe** :
   - Google vous donnera un mot de passe de 16 caractères (avec des espaces)
   - Exemple : `abcd efgh ijkl mnop`
   - ⚠️ **Enlevez les espaces** : `abcdefghijklmnop`
   - C'est ce mot de passe que vous mettrez dans `MAIL_PASSWORD`

---

## ✅ Exemple de Configuration Complète

Voici un exemple complet avec des valeurs fictives :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=monrestaurant@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=monrestaurant@gmail.com
MAIL_FROM_NAME="Mon Miam Miam"
FRONTEND_URL=http://localhost:3000
```

---

## 🧪 Test de la Configuration

1. **Redémarrez votre serveur Laravel** (si nécessaire)
2. **Testez avec "Mot de passe oublié"** :
   - Utilisez un email valide de votre base de données
   - Cliquez sur "Envoyer le lien de réinitialisation"
   - Vérifiez votre boîte email (et les spams)

3. **Vérifiez les logs** si l'email n'arrive pas :
   - Fichier : `storage/logs/laravel.log`
   - Cherchez les erreurs liées à MAIL

---

## ⚠️ Erreurs Courantes

**"Authentication failed"** :
- Vérifiez que vous utilisez un **mot de passe d'application**, pas votre mot de passe Gmail normal
- Vérifiez que la vérification en deux étapes est activée

**"Connection timeout"** :
- Vérifiez votre connexion internet
- Vérifiez que votre firewall autorise les connexions sortantes sur le port 587

**L'email n'arrive pas** :
- Vérifiez les spams/courrier indésirable
- Vérifiez que `MAIL_FROM_ADDRESS` correspond à `MAIL_USERNAME`
- Vérifiez les logs Laravel pour les erreurs

---

## 📝 Résumé : Ce que VOUS devez remplir

| Variable | Action |
|----------|--------|
| `MAIL_USERNAME` | ✅ **Votre email Gmail** (ex: `monemail@gmail.com`) |
| `MAIL_PASSWORD` | ✅ **Mot de passe d'application Gmail** (16 caractères sans espaces) |
| `MAIL_FROM_ADDRESS` | ✅ **Le même email** que `MAIL_USERNAME` |
| `MAIL_FROM_NAME` | ✅ **Nom de votre restaurant** (optionnel) |
| `FRONTEND_URL` | ✅ **URL de votre frontend** (ex: `http://localhost:3000`) |
| Le reste | ✅ **Ne pas modifier** (garde les valeurs par défaut) |

---

## 💡 Alternative : Mailtrap (Pour les tests)

Si vous préférez tester sans configurer Gmail, vous pouvez utiliser Mailtrap (gratuit) :

1. Créez un compte sur https://mailtrap.io
2. Créez une "Inbox" pour les tests
3. Utilisez leurs identifiants SMTP :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre-username-mailtrap
MAIL_PASSWORD=votre-password-mailtrap
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@monmiammiam.com
MAIL_FROM_NAME="Mon Miam Miam"
FRONTEND_URL=http://localhost:3000
```

Avec Mailtrap, les emails n'arrivent pas vraiment, mais ils sont capturés sur leur plateforme pour les tests.

---

**Besoin d'aide ?** Consultez `CONFIGURATION_EMAIL.md` pour plus de détails.

