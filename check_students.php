<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "🔍 Utilisateurs étudiants disponibles:\n\n";

$students = User::where('role', 'student')->get(['id', 'name', 'email', 'role', 'loyalty_points']);

if ($students->count() > 0) {
    foreach ($students as $student) {
        echo "👤 {$student->name}\n";
        echo "   📧 Email: {$student->email}\n";
        echo "   🎓 Rôle: {$student->role}\n";
        echo "   💎 Points: {$student->loyalty_points}\n";
        echo "   🔑 Mot de passe: password\n\n";
    }
} else {
    echo "❌ Aucun utilisateur étudiant trouvé.\n";
    echo "Créons un utilisateur étudiant...\n\n";

    $student = User::create([
        'name' => 'Étudiant Test',
        'email' => 'etudiant@miammiam.com',
        'password' => bcrypt('password'),
        'role' => 'student',
        'loyalty_points' => 50,
        'referral_code' => 'ETU' . rand(1000, 9999),
        'phone' => '+237 6XX XXX XXX'
    ]);

    echo "✅ Utilisateur étudiant créé:\n";
    echo "👤 {$student->name}\n";
    echo "📧 Email: {$student->email}\n";
    echo "🔑 Mot de passe: password\n";
    echo "💎 Points: {$student->loyalty_points}\n";
}

echo "\n🎯 Pour vous connecter en tant qu'étudiant:\n";
echo "1. Ouvrez le fichier de test: test_complete_api.html\n";
echo "2. Utilisez l'email et le mot de passe ci-dessus\n";
echo "3. Cliquez sur 'Se connecter'\n";

