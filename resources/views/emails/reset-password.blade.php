<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation de votre mot de passe</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #CFBD97;
        }
        .header h1 {
            color: #CFBD97;
            margin: 0;
            font-size: 24px;
        }
        .content {
            margin: 20px 0;
        }
        .content p {
            margin: 15px 0;
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #CFBD97;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            font-size: 16px;
        }
        .button:hover {
            background-color: #b8a584;
        }
        .token-info {
            background-color: #f9f9f9;
            border-left: 4px solid #CFBD97;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .token-info code {
            background-color: #e8e8e8;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
            word-break: break-all;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
        .warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🍽️ Mon Miam Miam</h1>
            <p style="color: #666; margin: 5px 0;">Réinitialisation de votre mot de passe</p>
        </div>

        <div class="content">
            <p>Bonjour,</p>

            <p>Vous avez demandé la réinitialisation de votre mot de passe pour votre compte <strong>{{ $email }}</strong>.</p>

            <p>Cliquez sur le bouton ci-dessous pour réinitialiser votre mot de passe :</p>

            <div class="button-container">
                <a href="{{ $resetUrl }}" class="button">Réinitialiser mon mot de passe</a>
            </div>

            <p>Ou copiez-collez ce lien dans votre navigateur :</p>

            <div class="token-info">
                <code>{{ $resetUrl }}</code>
            </div>

            <div class="warning">
                <strong>⚠️ Important :</strong>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Ce lien est valide pendant <strong>60 minutes</strong> uniquement.</li>
                    <li>Si vous n'avez pas demandé cette réinitialisation, ignorez cet email.</li>
                    <li>Ne partagez jamais ce lien avec quelqu'un d'autre.</li>
                </ul>
            </div>

            <p>Si le bouton ne fonctionne pas, vous pouvez aussi utiliser le token de réinitialisation :</p>

            <div class="token-info">
                <strong>Token :</strong><br>
                <code>{{ $token }}</code>
            </div>

            <p>Si vous avez des questions, n'hésitez pas à nous contacter.</p>

            <p>Cordialement,<br>
            <strong>L'équipe Mon Miam Miam</strong></p>
        </div>

        <div class="footer">
            <p>Cet email a été envoyé automatiquement. Merci de ne pas y répondre.</p>
            <p>© {{ date('Y') }} Mon Miam Miam. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>

