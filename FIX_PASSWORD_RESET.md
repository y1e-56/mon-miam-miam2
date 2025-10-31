# 🔧 Guide de diagnostic et correction - Réinitialisation de mot de passe

## 🔍 Diagnostic rapide

Exécutez le script de diagnostic :

```bash
php diagnostic-password-reset.php [email_utilisateur]
```

Exemple :
```bash
php diagnostic-password-reset.php student@example.com
```

## ❌ Problèmes courants et solutions

### 1. **Email non configuré (SMTP)**

**Symptôme** : Les emails ne sont pas envoyés, aucun message d'erreur clair.

**Solution** : Vérifiez votre fichier `.env` :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-de-passe-app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=votre-email@gmail.com
MAIL_FROM_NAME="Mon Miam Miam"
```

**Pour Gmail** :
1. Activez l'authentification à 2 facteurs
2. Créez un "App Password" (Mot de passe d'application)
3. Utilisez ce mot de passe dans `MAIL_PASSWORD`

### 2. **Table `password_resets` manquante**

**Symptôme** : Erreur lors de la création du token.

**Solution** :
```bash
php artisan migrate
```

Vérifiez que la migration s'est bien exécutée :
```bash
php artisan migrate:status | grep password_resets
```

### 3. **Token expiré ou invalide**

**Symptôme** : Le token ne fonctionne plus après quelques minutes.

**Cause** : Les tokens expirent après 60 minutes (configuré dans `config/auth.php`).

**Solution** : Demandez un nouveau lien de réinitialisation.

### 4. **Email dans les spams**

**Symptôme** : L'email est envoyé mais n'apparaît pas dans la boîte de réception.

**Solution** :
- Vérifiez le dossier SPAM/Courrier indésirable
- Ajoutez l'expéditeur (MAIL_FROM_ADDRESS) à vos contacts

### 5. **Configuration email incorrecte**

**Diagnostic** :
```bash
php artisan tinker
```

Puis dans Tinker :
```php
config('mail.default')
config('mail.mailers.smtp.host')
config('mail.mailers.smtp.port')
config('mail.mailers.smtp.username')
// Vérifiez que ces valeurs sont correctes
```

### 6. **Erreur SMTP de connexion**

**Symptôme** : Erreur "Connection refused" ou "Authentication failed".

**Solutions** :
- Vérifiez que le port n'est pas bloqué par le firewall
- Pour Gmail, utilisez le port 587 avec TLS
- Vérifiez que `MAIL_USERNAME` et `MAIL_PASSWORD` sont corrects
- Pour Gmail, utilisez un "App Password", pas votre mot de passe normal

## 📝 Vérifications à faire

### 1. Vérifier les logs

Consultez `storage/logs/laravel.log` pour voir les erreurs détaillées :

```bash
# Windows
type storage\logs\laravel.log | findstr /i "password reset email"

# Linux/Mac
tail -f storage/logs/laravel.log | grep -i "password reset"
```

### 2. Tester l'envoi d'email manuellement

Utilisez le script de test :
```bash
php test-email-sending.php
```

Ou via Tinker :
```bash
php artisan tinker
```

Puis :
```php
$user = App\Models\User::where('email', 'email@example.com')->first();
$token = Illuminate\Support\Facades\Password::createToken($user);
Mail::to($user->email)->send(new App\Mail\ResetPasswordMail($token, $user->email));
```

### 3. Vérifier la base de données

Vérifiez que les tokens sont bien stockés :

```sql
SELECT * FROM password_resets ORDER BY created_at DESC LIMIT 10;
```

### 4. Vérifier la configuration Laravel

```bash
php artisan config:cache
php artisan config:clear
```

Puis testez à nouveau.

## ✅ Solutions par étape

### Étape 1 : Configuration de base

1. Vérifiez que la table `password_resets` existe
2. Configurez SMTP dans `.env`
3. Testez la connexion SMTP

### Étape 2 : Test d'envoi

1. Utilisez le script `diagnostic-password-reset.php`
2. Vérifiez les logs pour les erreurs
3. Testez avec un email réel

### Étape 3 : Vérification du token

1. Vérifiez que le token est créé et stocké en base
2. Vérifiez que le lien dans l'email est correct
3. Testez le reset avec le token

## 🔐 Configuration recommandée pour la production

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votredomaine.com
MAIL_FROM_NAME="Mon Miam Miam"
```

## 📧 Services email alternatifs

Si Gmail ne fonctionne pas, essayez :

### Mailtrap (pour les tests)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre-username-mailtrap
MAIL_PASSWORD=votre-password-mailtrap
```

### SendGrid
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=votre-api-key-sendgrid
```

### Mailgun
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=votre-username-mailgun
MAIL_PASSWORD=votre-password-mailgun
```

---

**En cas de problème persistant, consultez les logs détaillés dans `storage/logs/laravel.log`**

