<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "🔧 Mise à jour des rôles des utilisateurs...\n\n";

// Mettre à jour les utilisateurs existants avec leurs rôles
$users = User::all();

foreach ($users as $user) {
    // Déterminer le rôle basé sur l'email
    if (str_contains($user->email, 'admin')) {
        $user->role = 'admin';
    } elseif (str_contains($user->email, 'gerant')) {
        $user->role = 'gerant';
    } elseif (str_contains($user->email, 'employe') || str_contains($user->email, 'employee')) {
        $user->role = 'employee';
    } elseif (str_contains($user->email, 'etudiant') || str_contains($user->email, 'student')) {
        $user->role = 'student';
    } else {
        $user->role = 'student'; // Par défaut
    }
    
    $user->save();
    echo "✅ {$user->name} ({$user->email}) → Rôle: {$user->role}\n";
}

echo "\n🎓 Création d'un utilisateur étudiant de test...\n";

// Créer un utilisateur étudiant de test
$student = User::firstOrCreate(
    ['email' => 'etudiant@miammiam.com'],
    [
        'name' => 'Étudiant Miam',
        'password' => bcrypt('password'),
        'role' => 'student',
        'loyalty_points' => 50,
        'referral_code' => 'ETU' . rand(1000, 9999),
        'phone' => '+237 6XX XXX XXX'
    ]
);

echo "👤 Utilisateur étudiant:\n";
echo "   📧 Email: {$student->email}\n";
echo "   🔑 Mot de passe: password\n";
echo "   💎 Points: {$student->loyalty_points}\n";
echo "   🎓 Rôle: {$student->role}\n\n";

echo "🎯 Pour vous connecter en tant qu'étudiant:\n";
echo "1. Ouvrez: test_complete_api.html\n";
echo "2. Email: {$student->email}\n";
echo "3. Mot de passe: password\n";
echo "4. Cliquez sur 'Se connecter'\n\n";

echo "📋 Tous les utilisateurs disponibles:\n";
User::all(['name', 'email', 'role'])->each(function($user) {
    echo "   👤 {$user->name} ({$user->email}) - {$user->role}\n";
});

