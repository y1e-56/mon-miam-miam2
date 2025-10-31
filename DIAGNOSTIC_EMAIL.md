# 🔍 Diagnostic - Pourquoi je ne reçois pas d'email

## ✅ Checklist de Vérification

### 1. Vérifier que SMTP est bien configuré

Exécutez le script de diagnostic :
```bash
php test_email_sending.php
```

Ce script va :
- ✅ Vérifier votre configuration SMTP
- ✅ Tester la connexion au serveur SMTP
- ✅ Tenter d'envoyer un email de test
- ✅ Afficher les erreurs détaillées

### 2. Vérifications Manuelles

#### A. Vérifier votre fichier `.env`

Ouvrez votre fichier `.env` et vérifiez que ces lignes sont présentes et correctes :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com        ← Votre email Gmail COMPLET
MAIL_PASSWORD=votre-mot-de-passe-app       ← Mot de passe d'application (16 caractères)
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=votre-email@gmail.com    ← Même email que MAIL_USERNAME
MAIL_FROM_NAME="Mon Miam Miam"
FRONTEND_URL=http://localhost:3000
```

**❌ Erreurs courantes :**
- `MAIL_USERNAME` vide ou incomplet
- `MAIL_PASSWORD` vide ou incorrect (utilisez un mot de passe d'application Gmail)
- `MAIL_FROM_ADDRESS` différent de `MAIL_USERNAME`
- Guillemets manquants autour de `MAIL_FROM_NAME`

#### B. Vérifier les logs Laravel

Regardez les derniers logs dans `storage/logs/laravel.log` :

```bash
# Windows PowerShell
Get-Content storage\logs\laravel.log -Tail 50
```

Cherchez les erreurs qui commencent par :
- `Erreur envoi email`
- `Authentication failed`
- `Connection timeout`
- `SMTP`

### 3. Causes Fréquentes

#### 🔴 Cause 1 : Mot de passe Gmail incorrect

**Symptôme :** `Authentication failed` dans les logs

**Solution :**
1. Allez sur https://myaccount.google.com/apppasswords
2. Créez un nouveau mot de passe d'application
3. Copiez le mot de passe de 16 caractères (SANS les espaces)
4. Mettez-le dans `MAIL_PASSWORD` dans votre `.env`
5. Redémarrez le serveur Laravel

**⚠️ Important :** 
- Ce n'est **PAS** votre mot de passe Gmail normal
- Vous devez avoir la vérification en deux étapes activée
- Le mot de passe d'application doit avoir exactement 16 caractères (sans espaces)

#### 🔴 Cause 2 : Vérification en deux étapes non activée

**Symptôme :** Impossible de créer un mot de passe d'application

**Solution :**
1. Allez sur https://myaccount.google.com/security
2. Activez "Vérification en deux étapes"
3. Suivez les instructions
4. Ensuite, créez un mot de passe d'application

#### 🔴 Cause 3 : Port bloqué par le firewall

**Symptôme :** `Connection timeout` dans les logs

**Solution :**
- Vérifiez que votre firewall/autorisation autorise les connexions sortantes sur le port 587
- Essayez avec le port 465 (SSL) au lieu de 587 (TLS)

Si port 465 :
```env
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
```

#### 🔴 Cause 4 : Email dans les spams

**Symptôme :** L'email est envoyé (pas d'erreur dans les logs) mais n'arrive pas

**Solution :**
1. Vérifiez votre dossier **Spam/Courrier indésirable**
2. Cherchez un email de "Mon Miam Miam"
3. Marquez-le comme "Non spam" pour les futurs emails

#### 🔴 Cause 5 : Configuration non sauvegardée

**Symptôme :** Les changements dans `.env` ne sont pas pris en compte

**Solution :**
1. **Sauvegardez** le fichier `.env` après modification
2. **Redémarrez** votre serveur Laravel (Ctrl+C puis relancez)
3. **Videz le cache** de configuration :
```bash
php artisan config:clear
php artisan cache:clear
```

#### 🔴 Cause 6 : Gmail bloque les applications moins sécurisées

**Symptôme :** `Authentication failed` même avec le bon mot de passe d'application

**Solution :**
1. Allez sur https://myaccount.google.com/security
2. Activez "Accès aux applications moins sécurisées" (si disponible)
3. Ou utilisez OAuth2 au lieu du mot de passe d'application (plus complexe)

### 4. Test Rapide

Pour tester rapidement si l'email fonctionne, utilisez le script de test :

```bash
php test_email_sending.php
```

Entrez votre email et voyez si vous recevez le test.

### 5. Alternative : Mailtrap pour les tests

Si Gmail ne fonctionne pas, utilisez Mailtrap (gratuit pour les tests) :

1. Créez un compte sur https://mailtrap.io
2. Créez une "Inbox" pour les tests
3. Copiez les identifiants SMTP fournis
4. Mettez-les dans votre `.env` :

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

Avec Mailtrap, les emails n'arrivent pas vraiment, mais ils sont capturés sur leur plateforme pour que vous puissiez les voir et tester.

### 6. Commandes Utiles

```bash
# Vider le cache de configuration
php artisan config:clear

# Voir la configuration actuelle
php artisan tinker
>>> config('mail.default')
>>> config('mail.mailers.smtp.host')

# Voir les logs en temps réel
Get-Content storage\logs\laravel.log -Wait -Tail 20
```

### 7. Si Rien ne Fonctionne

1. **Vérifiez les logs** : `storage/logs/laravel.log`
2. **Exécutez le script de diagnostic** : `php test_email_sending.php`
3. **Utilisez Mailtrap** temporairement pour tester
4. **Vérifiez votre connexion internet** et firewall
5. **Contactez votre administrateur système** si le problème persiste

---

**💡 Astuce :** Si vous voyez le message "Email envoyé avec succès" dans le frontend mais que vous ne recevez rien, vérifiez d'abord les **spams** avant de vérifier la configuration SMTP.

