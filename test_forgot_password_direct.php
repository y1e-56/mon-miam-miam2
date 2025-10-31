<?php
/**
 * Test direct de la réinitialisation de mot de passe
 * Usage: php test_forgot_password_direct.php email@example.com
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$testEmail = $argv[1] ?? null;

if (!$testEmail) {
    echo "Usage: php test_forgot_password_direct.php email@example.com\n";
    exit(1);
}

echo "========================================\n";
echo "TEST DIRECT - MOT DE PASSE OUBLIÉ\n";
echo "========================================\n\n";

try {
    // Vérifier que l'utilisateur existe
    $user = \App\Models\User::where('email', $testEmail)->first();

    if (!$user) {
        echo "❌ ERREUR: Aucun utilisateur trouvé avec l'email: {$testEmail}\n";
        echo "\nVérifiez dans la base de données si cet email existe.\n";
        exit(1);
    }

    echo "✅ Utilisateur trouvé:\n";
    echo "   - ID: {$user->id}\n";
    echo "   - Nom: {$user->name}\n";
    echo "   - Email dans DB: {$user->email}\n";
    echo "   - Email demandé: {$testEmail}\n";

    if ($user->email !== $testEmail) {
        echo "⚠️ ATTENTION: L'email dans la DB ({$user->email}) est différent de celui demandé ({$testEmail})\n";
        echo "L'email sera envoyé à: {$user->email}\n\n";
    }

    // Créer le token
    echo "\nCréation du token...\n";
    $token = \Illuminate\Support\Facades\Password::createToken($user);
    echo "✅ Token créé: " . substr($token, 0, 20) . "...\n\n";

    // Tester l'envoi d'email
    echo "Envoi de l'email de réinitialisation...\n";

    $startTime = microtime(true);

    try {
        $result = \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\ResetPasswordMail($token, $user->email));

        $endTime = microtime(true);
        $duration = round(($endTime - $startTime) * 1000, 2);

        echo "✅ Email envoyé avec succès!\n";
        echo "   - Durée: {$duration} ms\n";
        echo "   - Résultat Mail::send(): " . ($result === null ? 'null' : (is_bool($result) ? ($result ? 'true' : 'false') : gettype($result))) . "\n";
        echo "   - Email destinataire: {$user->email}\n\n";

        echo "📧 Vérifiez maintenant:\n";
        echo "   1. Votre boîte de réception pour: {$user->email}\n";
        echo "   2. Votre dossier SPAM/COURRIER INDÉSIRABLE\n";
        echo "   3. L'email devrait arriver dans quelques secondes\n\n";

        echo "🔍 Informations de debug:\n";
        echo "   - Configuration SMTP: " . config('mail.default') . "\n";
        echo "   - Host: " . config('mail.mailers.smtp.host') . "\n";
        echo "   - From: " . config('mail.from.address') . "\n\n";

    } catch (\Exception $e) {
        echo "❌ ERREUR lors de l'envoi:\n";
        echo "   - Message: " . $e->getMessage() . "\n";
        echo "   - Fichier: " . $e->getFile() . "\n";
        echo "   - Ligne: " . $e->getLine() . "\n";
        echo "\n" . $e->getTraceAsString() . "\n";
        exit(1);
    }

    echo "✅ Test terminé avec succès!\n";

} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    echo "\n" . $e->getTraceAsString() . "\n";
    exit(1);
}

