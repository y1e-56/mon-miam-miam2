<?php

/**
 * Script de diagnostic pour le système de réinitialisation de mot de passe
 * 
 * Usage: php diagnostic-password-reset.php [email]
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Mail\ResetPasswordMail;

echo "========================================\n";
echo "  Diagnostic Systeme Mot de Passe\n";
echo "========================================\n\n";

// 1. Vérifier la configuration email
echo "1. Configuration email:\n";
echo "   MAIL_MAILER: " . config('mail.default') . "\n";
echo "   MAIL_HOST: " . config('mail.mailers.smtp.host') . "\n";
echo "   MAIL_PORT: " . config('mail.mailers.smtp.port') . "\n";
echo "   MAIL_ENCRYPTION: " . config('mail.mailers.smtp.encryption') . "\n";
echo "   MAIL_USERNAME: " . (config('mail.mailers.smtp.username') ? 'Configuré (' . substr(config('mail.mailers.smtp.username'), 0, 5) . '...)' : 'NON CONFIGURÉ') . "\n";
echo "   MAIL_PASSWORD: " . (config('mail.mailers.smtp.password') ? 'Configuré (***)' : 'NON CONFIGURÉ') . "\n";
echo "   MAIL_FROM_ADDRESS: " . config('mail.from.address') . "\n";
echo "   MAIL_FROM_NAME: " . config('mail.from.name') . "\n";
echo "\n";

// 2. Vérifier la table password_resets
echo "2. Vérification de la table password_resets:\n";
try {
    $tableExists = DB::select("SELECT EXISTS (
        SELECT FROM information_schema.tables 
        WHERE table_schema = 'public' 
        AND table_name = 'password_resets'
    )");
    if ($tableExists && $tableExists[0]->exists) {
        echo "   ✅ Table password_resets existe\n";
        $count = DB::table('password_resets')->count();
        echo "   Nombre de tokens en base: {$count}\n";
    } else {
        echo "   ❌ Table password_resets n'existe pas !\n";
        echo "   Exécutez: php artisan migrate\n";
    }
} catch (\Exception $e) {
    echo "   ⚠️  Erreur lors de la vérification: " . $e->getMessage() . "\n";
}
echo "\n";

// 3. Vérifier le modèle User
echo "3. Vérification du modèle User:\n";
try {
    $userCount = User::count();
    echo "   ✅ Modèle User accessible\n";
    echo "   Nombre d'utilisateurs en base: {$userCount}\n";
} catch (\Exception $e) {
    echo "   ❌ Erreur: " . $e->getMessage() . "\n";
}
echo "\n";

// 4. Tester l'envoi d'email si un email est fourni
$email = $argv[1] ?? null;
if ($email) {
    echo "4. Test d'envoi d'email pour: {$email}\n";
    
    $user = User::where('email', $email)->first();
    if (!$user) {
        echo "   ❌ Aucun utilisateur trouvé avec cet email.\n";
        exit(1);
    }
    
    echo "   ✅ Utilisateur trouvé: {$user->name} (ID: {$user->id}, Role: {$user->role})\n";
    
    try {
        // Créer un token de test
        $token = Password::createToken($user);
        echo "   ✅ Token créé: " . substr($token, 0, 20) . "...\n";
        
        // Vérifier que le token est en base
        $passwordReset = DB::table('password_resets')
            ->where('email', $email)
            ->first();
        if ($passwordReset) {
            echo "   ✅ Token stocké en base de données\n";
        } else {
            echo "   ⚠️  Token non trouvé en base après création\n";
        }
        
        // Tester l'envoi d'email
        echo "   Envoi de l'email...\n";
        Mail::to($email)->send(new ResetPasswordMail($token, $email));
        echo "   ✅ Email envoyé avec succès !\n";
        
        if (config('mail.default') === 'log') {
            echo "   ℹ️  Mode 'log': Vérifiez storage/logs/laravel.log pour voir l'email\n";
        } else if (config('mail.default') === 'array') {
            echo "   ℹ️  Mode 'array': L'email est en mémoire uniquement\n";
        } else {
            echo "   ℹ️  L'email devrait être dans votre boîte de réception (et les spams)\n";
        }
        
    } catch (\Exception $e) {
        echo "   ❌ Erreur: " . $e->getMessage() . "\n";
        echo "   Type: " . get_class($e) . "\n";
        echo "   Fichier: " . $e->getFile() . ":" . $e->getLine() . "\n";
        exit(1);
    }
} else {
    echo "4. Pour tester l'envoi d'email, exécutez:\n";
    echo "   php diagnostic-password-reset.php email@example.com\n\n";
}

echo "========================================\n";
echo "  Diagnostic terminé\n";
echo "========================================\n";

