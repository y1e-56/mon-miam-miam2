<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "🔧 Mise à jour des points de tous les utilisateurs...\n\n";

try {
    $users = User::all();

    foreach ($users as $user) {
        echo "Utilisateur : {$user->name} (ID: {$user->id})\n";
        echo "Points actuels : {$user->loyalty_points}\n";

        $user->loyalty_points = 100;
        $user->save();

        echo "✅ Points mis à jour : {$user->loyalty_points}\n\n";
    }

    echo "✅ Tous les utilisateurs mis à jour !\n";

} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
}
