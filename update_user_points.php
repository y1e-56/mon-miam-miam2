<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "🔧 Mise à jour des points utilisateur...\n\n";

try {
    $user = User::find(4);

    if (!$user) {
        echo "❌ Utilisateur non trouvé\n";
        exit;
    }

    echo "Utilisateur actuel : {$user->name}\n";
    echo "Points actuels : {$user->loyalty_points}\n";

    $user->loyalty_points = 100;
    $user->save();

    echo "✅ Points mis à jour : {$user->loyalty_points}\n";

} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
}
