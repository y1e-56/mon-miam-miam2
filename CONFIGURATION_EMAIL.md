# Configuration Email pour la Réinitialisation de Mot de Passe

## Configuration SMTP dans Laravel

Pour que les emails de réinitialisation de mot de passe soient réellement envoyés, vous devez configurer SMTP dans votre fichier `.env`.

### Configuration Gmail (Recommandé pour les tests)

Ajoutez ces lignes dans votre fichier `.env` :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-de-passe-app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=votre-email@gmail.com
MAIL_FROM_NAME="Mon Miam Miam"
FRONTEND_URL=http://localhost:3000
```

**Important pour Gmail :**
- Vous devez utiliser un **mot de passe d'application** Gmail, pas votre mot de passe habituel
- Pour créer un mot de passe d'application :
  1. Allez sur https://myaccount.google.com/security
  2. Activez la vérification en deux étapes
  3. Allez dans "Mots de passe des applications"
  4. Créez un nouveau mot de passe d'application pour "Mail"

### Configuration avec un autre service SMTP

#### Mailtrap (Pour le développement)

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

#### SendGrid

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=votre-api-key-sendgrid
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@monmiammiam.com
MAIL_FROM_NAME="Mon Miam Miam"
FRONTEND_URL=http://localhost:3000
```

#### Mailgun

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=votre-username-mailgun
MAIL_PASSWORD=votre-password-mailgun
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@monmiammiam.com
MAIL_FROM_NAME="Mon Miam Miam"
FRONTEND_URL=http://localhost:3000
```

### Configuration de l'URL Frontend

Assurez-vous de définir `FRONTEND_URL` dans votre `.env` pour que le lien de réinitialisation pointe vers votre application frontend :

```env
FRONTEND_URL=http://localhost:3000
# Ou en production :
FRONTEND_URL=https://votre-domaine.com
```

### Vérification de la Configuration

Après avoir configuré votre `.env`, testez l'envoi d'email :

1. Redémarrez votre serveur Laravel si nécessaire
2. Utilisez la fonctionnalité "Mot de passe oublié" dans votre application
3. Vérifiez votre boîte email (et les spams)

### Mode Développement

Si vous êtes en mode développement et que SMTP n'est pas configuré :
- Le système retournera le token dans la réponse JSON pour faciliter les tests
- Le token sera également loggé dans les fichiers de log Laravel

### Troubleshooting

**L'email n'arrive pas ?**
1. Vérifiez votre dossier spam/courrier indésirable
2. Vérifiez les logs Laravel : `storage/logs/laravel.log`
3. Vérifiez que votre configuration SMTP est correcte
4. Testez avec un service comme Mailtrap d'abord

**Erreur "Connection timeout" ?**
- Vérifiez que votre firewall autorise les connexions SMTP sortantes (port 587 ou 465)
- Vérifiez que vos identifiants SMTP sont corrects

**Erreur "Authentication failed" ?**
- Pour Gmail : utilisez un mot de passe d'application, pas votre mot de passe normal
- Vérifiez que l'utilisateur SMTP a les permissions nécessaires

