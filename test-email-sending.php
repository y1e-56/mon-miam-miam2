<?php

/**
 * Script de test pour vérifier la configuration email
 * et tester l'envoi d'emails de réinitialisation de mot de passe
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use App\Mail\ResetPasswordMail;
use App\Models\User;

echo "========================================\n";
echo "  Test de configuration email\n";
echo "========================================\n\n";

// 1. Vérifier la configuration email
echo "1. Configuration email :\n";
echo "   MAIL_MAILER: " . config('mail.default') . "\n";
echo "   MAIL_HOST: " . config('mail.mailers.smtp.host') . "\n";
echo "   MAIL_PORT: " . config('mail.mailers.smtp.port') . "\n";
echo "   MAIL_ENCRYPTION: " . config('mail.mailers.smtp.encryption') . "\n";
echo "   MAIL_USERNAME: " . (config('mail.mailers.smtp.username') ? 'Configuré' : 'NON CONFIGURÉ') . "\n";
echo "   MAIL_PASSWORD: " . (config('mail.mailers.smtp.password') ? 'Configuré' : 'NON CONFIGURÉ') . "\n";
echo "   MAIL_FROM_ADDRESS: " . config('mail.from.address') . "\n";
echo "   MAIL_FROM_NAME: " . config('mail.from.name') . "\n";
echo "\n";

// 2. Demander l'email à tester
echo "2. Entrez l'email à tester (ou appuyez sur Entrée pour quitter) :\n";
$handle = fopen("php://stdin", "r");
$email = trim(fgets($handle));
fclose($handle);

if (empty($email)) {
    echo "Test annulé.\n";
    exit(0);
}

// 3. Vérifier que l'utilisateur existe
echo "\n3. Vérification de l'utilisateur...\n";
$user = User::where('email', $email)->first();

if (!$user) {
    echo "   ❌ Aucun utilisateur trouvé avec l'email : {$email}\n";
    echo "   Veuillez créer un utilisateur d'abord.\n";
    exit(1);
}

echo "   ✅ Utilisateur trouvé : {$user->name} (ID: {$user->id}, Role: {$user->role})\n";

// 4. Créer un token de test
echo "\n4. Création du token de réinitialisation...\n";
try {
    $token = \Illuminate\Support\Facades\Password::createToken($user);
    echo "   ✅ Token créé : " . substr($token, 0, 20) . "...\n";
} catch (\Exception $e) {
    echo "   ❌ Erreur lors de la création du token : " . $e->getMessage() . "\n";
    exit(1);
}

// 5. Tester l'envoi d'email
echo "\n5. Test d'envoi d'email...\n";

try {
    // Si c'est en mode log, on peut quand même tester
    if (config('mail.default') === 'log') {
        echo "   ⚠️  Mode 'log' détecté. L'email sera écrit dans les logs.\n";
        echo "   Vérifiez storage/logs/laravel.log pour voir l'email.\n";
    } else if (config('mail.default') === 'array') {
        echo "   ⚠️  Mode 'array' détecté. L'email sera stocké en mémoire.\n";
    } else {
        echo "   Envoi de l'email via " . config('mail.default') . "...\n";
    }

    Mail::to($email)->send(new ResetPasswordMail($token, $email));

    echo "   ✅ Email envoyé avec succès !\n";
    echo "\n";
    echo "========================================\n";
    echo "  Résultat du test\n";
    echo "========================================\n";
    echo "✅ Email envoyé à : {$email}\n";
    echo "✅ Token créé et valide\n";
    echo "\n";
    echo "📧 Si vous n'avez pas reçu l'email :\n";
    echo "   1. Vérifiez votre dossier SPAM\n";
    echo "   2. Vérifiez que MAIL_USERNAME et MAIL_PASSWORD sont corrects dans .env\n";
    echo "   3. Vérifiez les logs : storage/logs/laravel.log\n";
    echo "   4. Testez la connexion SMTP avec un autre outil\n";
    echo "\n";

} catch (\Exception $e) {
    echo "   ❌ Erreur lors de l'envoi : " . $e->getMessage() . "\n";
    echo "   Stack trace :\n" . $e->getTraceAsString() . "\n";
    echo "\n";
    echo "🔧 Solutions possibles :\n";
    echo "   1. Vérifiez MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD dans .env\n";
    echo "   2. Pour Gmail, utilisez un 'App Password' si 2FA est activé\n";
    echo "   3. Vérifiez que le port n'est pas bloqué par le firewall\n";
    echo "   4. Testez avec un autre service email (Mailtrap, SendGrid, etc.)\n";
    exit(1);
}

