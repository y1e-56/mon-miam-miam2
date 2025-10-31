<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Referral;

echo "🔗 Test du système de parrainage...\n\n";

// Vérifier les utilisateurs existants
$users = User::all();
echo "👥 Utilisateurs existants :\n";
foreach ($users as $user) {
    echo "• {$user->name} ({$user->email}) - Code: {$user->referral_code} - Points: {$user->loyalty_points}\n";
}

echo "\n🔗 Parrainages existants :\n";
$referrals = Referral::with(['referrer', 'referred'])->get();
foreach ($referrals as $referral) {
    echo "• {$referral->referrer->name} → {$referral->referred->name} (Status: {$referral->status}, Points: {$referral->points_awarded})\n";
}

echo "\n🧪 Test d'inscription avec code de parrainage...\n";

// Simuler une inscription avec code de parrainage
$testUser = User::create([
    'name' => 'Test User',
    'email' => 'test.user.' . time() . '@example.com',
    'password' => bcrypt('password123'),
    'phone' => '+237 690 000 000',
    'referral_code' => 'TEST' . time(),
    'role' => 'student',
    'loyalty_points' => 0,
]);

echo "✅ Utilisateur de test créé : {$testUser->name} (Code: {$testUser->referral_code})\n";

// Tester avec un code de parrainage valide
if ($users->count() > 0) {
    $referrer = $users->first();
    echo "🔗 Test avec le code de parrainage : {$referrer->referral_code}\n";

    // Simuler l'utilisation du code de parrainage
    $referral = Referral::create([
        'referrer_id' => $referrer->id,
        'referred_id' => $testUser->id,
        'referral_date' => now(),
        'points_awarded' => 0,
        'status' => 'en attente',
    ]);

    echo "✅ Parrainage créé : {$referrer->name} → {$testUser->name}\n";

    // Donner des points bonus
    $testUser->addLoyaltyPoints(10);
    echo "✅ Points bonus attribués : {$testUser->loyalty_points} points\n";
}

echo "\n🎯 Résultat final :\n";
$testUser->refresh();
echo "• Utilisateur : {$testUser->name}\n";
echo "• Points : {$testUser->loyalty_points}\n";
echo "• Code de parrainage : {$testUser->referral_code}\n";

echo "\n✅ Test terminé !\n";

