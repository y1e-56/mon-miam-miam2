<?php
/**
 * Script pour trouver l'email d'un utilisateur
 * Usage: php find_user_email.php guydudu
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$searchTerm = $argv[1] ?? 'guydudu';

echo "========================================\n";
echo "RECHERCHE D'UTILISATEUR\n";
echo "========================================\n\n";

echo "Recherche de: '{$searchTerm}'\n\n";

// Chercher par nom
$usersByName = \App\Models\User::where('name', 'LIKE', "%{$searchTerm}%")->get();
echo "Résultats par nom:\n";
if ($usersByName->count() > 0) {
    foreach ($usersByName as $user) {
        echo "  ✅ ID: {$user->id} | Nom: {$user->name} | Email: {$user->email}\n";
    }
} else {
    echo "  ❌ Aucun utilisateur trouvé par nom\n";
}

echo "\n";

// Chercher par email
$usersByEmail = \App\Models\User::where('email', 'LIKE', "%{$searchTerm}%")->get();
echo "Résultats par email:\n";
if ($usersByEmail->count() > 0) {
    foreach ($usersByEmail as $user) {
        echo "  ✅ ID: {$user->id} | Nom: {$user->name} | Email: {$user->email}\n";
    }
} else {
    echo "  ❌ Aucun utilisateur trouvé par email\n";
}

echo "\n";

// Chercher tous les emails contenant "gmail" ou "gamil"
echo "Tous les emails avec 'gmail' ou 'gamil':\n";
$allGmailUsers = \App\Models\User::where('email', 'LIKE', '%gmail%')
    ->orWhere('email', 'LIKE', '%gamil%')
    ->get(['id', 'name', 'email']);

if ($allGmailUsers->count() > 0) {
    foreach ($allGmailUsers as $user) {
        echo "  - ID: {$user->id} | Nom: {$user->name} | Email: {$user->email}\n";
    }
} else {
    echo "  ❌ Aucun utilisateur avec gmail/gamil trouvé\n";
}

echo "\n";

// Afficher les derniers utilisateurs créés
echo "Derniers 5 utilisateurs créés:\n";
$recentUsers = \App\Models\User::orderBy('created_at', 'desc')->limit(5)->get(['id', 'name', 'email', 'created_at']);
foreach ($recentUsers as $user) {
    echo "  - ID: {$user->id} | Nom: {$user->name} | Email: {$user->email} | Créé: {$user->created_at}\n";
}

echo "\n========================================\n";
echo "FIN DE LA RECHERCHE\n";
echo "========================================\n";

