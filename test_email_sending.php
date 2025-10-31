<?php
/**
 * Script de test pour diagnostiquer l'envoi d'emails
 * Utilisation: php test_email_sending.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "========================================\n";
echo "TEST D'ENVOI D'EMAIL - DIAGNOSTIC\n";
echo "========================================\n\n";

// 1. Vérifier la configuration
echo "1. Vérification de la configuration:\n";
echo "------------------------------------\n";
echo "MAIL_MAILER: " . config('mail.default') . "\n";
echo "MAIL_HOST: " . config('mail.mailers.smtp.host') . "\n";
echo "MAIL_PORT: " . config('mail.mailers.smtp.port') . "\n";
echo "MAIL_USERNAME: " . (config('mail.mailers.smtp.username') ? substr(config('mail.mailers.smtp.username'), 0, 10) . '...' : 'NON CONFIGURÉ') . "\n";
echo "MAIL_PASSWORD: " . (config('mail.mailers.smtp.password') ? 'CONFIGURÉ (' . strlen(config('mail.mailers.smtp.password')) . ' caractères)' : 'NON CONFIGURÉ') . "\n";
echo "MAIL_ENCRYPTION: " . config('mail.mailers.smtp.encryption') . "\n";
echo "MAIL_FROM_ADDRESS: " . config('mail.from.address') . "\n";
echo "MAIL_FROM_NAME: " . config('mail.from.name') . "\n";
echo "FRONTEND_URL: " . env('FRONTEND_URL', 'NON CONFIGURÉ') . "\n\n";

// 2. Test de connexion SMTP
echo "2. Test de connexion SMTP:\n";
echo "---------------------------\n";
try {
    $transport = new \Swift_SmtpTransport(
        config('mail.mailers.smtp.host'),
        config('mail.mailers.smtp.port'),
        config('mail.mailers.smtp.encryption')
    );

    if (config('mail.mailers.smtp.username')) {
        $transport->setUsername(config('mail.mailers.smtp.username'));
    }

    if (config('mail.mailers.smtp.password')) {
        $transport->setPassword(config('mail.mailers.smtp.password'));
    }

    $transport->setTimeout(10);

    $swift = new \Swift_Mailer($transport);

    // Test de connexion
    echo "Tentative de connexion à " . config('mail.mailers.smtp.host') . ":" . config('mail.mailers.smtp.port') . "...\n";
    $swift->getTransport()->start();
    echo "✅ Connexion SMTP réussie!\n\n";

    // Test d'envoi
    echo "3. Test d'envoi d'email:\n";
    echo "------------------------\n";

    $testEmail = readline("Entrez votre adresse email pour recevoir le test: ");

    if (!filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
        echo "❌ Email invalide!\n";
        exit(1);
    }

    $message = (new \Swift_Message('Test Email - Mon Miam Miam'))
        ->setFrom([config('mail.from.address') => config('mail.from.name')])
        ->setTo([$testEmail])
        ->setBody('Ceci est un email de test depuis Mon Miam Miam. Si vous recevez cet email, la configuration SMTP fonctionne correctement!', 'text/plain');

    echo "Envoi de l'email de test à $testEmail...\n";
    $result = $swift->send($message);

    if ($result > 0) {
        echo "✅ Email envoyé avec succès! ($result email(s) envoyé(s))\n";
        echo "Vérifiez votre boîte de réception et votre dossier spam.\n\n";
    } else {
        echo "❌ Aucun email envoyé. Vérifiez les logs pour plus de détails.\n\n";
    }

    $swift->getTransport()->stop();

} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "\nDétails de l'erreur:\n";
    echo "- Code: " . $e->getCode() . "\n";
    echo "- Fichier: " . $e->getFile() . "\n";
    echo "- Ligne: " . $e->getLine() . "\n";
    echo "\nCauses possibles:\n";
    echo "1. Identifiants SMTP incorrects (username/password)\n";
    echo "2. Port bloqué par le firewall\n";
    echo "3. Gmail nécessite un 'mot de passe d'application' (pas le mot de passe normal)\n";
    echo "4. La vérification en deux étapes n'est pas activée sur Gmail\n";
    echo "5. Gmail bloque les connexions non sécurisées\n\n";
}

echo "4. Vérification des logs récents:\n";
echo "----------------------------------\n";
$logFile = storage_path('logs/laravel.log');
if (file_exists($logFile)) {
    $lines = file($logFile);
    $recentLines = array_slice($lines, -20);
    echo "Dernières 20 lignes du log:\n";
    foreach ($recentLines as $line) {
        if (stripos($line, 'mail') !== false || stripos($line, 'email') !== false || stripos($line, 'smtp') !== false) {
            echo trim($line) . "\n";
        }
    }
} else {
    echo "Aucun fichier de log trouvé.\n";
}

echo "\n========================================\n";
echo "FIN DU DIAGNOSTIC\n";
echo "========================================\n";

