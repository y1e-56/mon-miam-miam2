<?php
echo "🔄 Reset utilisateurs via Laravel\n\n";

// Charger Laravel
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// 1. Supprimer tous les utilisateurs sauf admin
echo "1️⃣ Suppression des utilisateurs de test...\n";
try {
    $deleted = User::where('email', '!=', 'admin@monmiammiam.com')->delete();
    echo "✅ $deleted utilisateurs supprimés\n\n";
} catch (Exception $e) {
    echo "❌ Erreur suppression: " . $e->getMessage() . "\n";
}

// 2. Créer les utilisateurs de base
echo "2️⃣ Création des utilisateurs de base...\n";

$users = [
    [
        'name' => 'Gérant Principal',
        'email' => 'gerant@monmiammiam.com',
        'password' => 'password123',
        'role' => 'gerant',
        'phone' => '+237123456789',
        'loyalty_points' => 0,
        'referral_code' => 'GER123456'
    ],
    [
        'name' => 'Étudiant Test',
        'email' => 'student@monmiammiam.com',
        'password' => 'password123',
        'role' => 'student',
        'phone' => '+237987654321',
        'loyalty_points' => 0,
        'referral_code' => 'STU123456'
    ],
    [
        'name' => 'Employé Test',
        'email' => 'employee@monmiammiam.com',
        'password' => 'password123',
        'role' => 'employee',
        'phone' => '+237555666777',
        'loyalty_points' => 0,
        'referral_code' => 'EMP123456'
    ]
];

foreach ($users as $userData) {
    try {
        $user = User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'password' => Hash::make($userData['password']),
            'role' => $userData['role'],
            'phone' => $userData['phone'],
            'loyalty_points' => $userData['loyalty_points'],
            'referral_code' => $userData['referral_code'],
            'email_verified_at' => now()
        ]);

        echo "✅ Utilisateur créé: {$user->name} ({$user->email}) - Rôle: {$user->role}\n";
    } catch (Exception $e) {
        echo "❌ Erreur création {$userData['name']}: " . $e->getMessage() . "\n";
    }
}

// 3. Vérification finale
echo "\n3️⃣ Vérification finale...\n";
try {
    $allUsers = User::all();
    echo "✅ Utilisateurs dans la base de données (" . $allUsers->count() . "):\n";
    foreach ($allUsers as $user) {
        echo "   - ID: {$user->id} | {$user->name} ({$user->email}) - Rôle: {$user->role}\n";
    }
} catch (Exception $e) {
    echo "❌ Erreur vérification: " . $e->getMessage() . "\n";
}

echo "\n🎯 Reset terminé !\n";
echo "✅ Base de données utilisateurs nettoyée\n";
echo "✅ Utilisateurs de base créés\n";
echo "✅ Prêt pour les tests\n";
echo "\n📋 Utilisateurs disponibles:\n";
echo "   👑 Admin: admin@monmiammiam.com / password123\n";
echo "   👨‍💼 Gérant: gerant@monmiammiam.com / password123\n";
echo "   👨‍🎓 Étudiant: student@monmiammiam.com / password123\n";
echo "   👨‍💻 Employé: employee@monmiammiam.com / password123\n";
?>
