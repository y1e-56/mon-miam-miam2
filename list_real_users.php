<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "🔍 Utilisateurs disponibles dans votre base de données:\n\n";

$users = User::all(['id', 'name', 'email', 'role', 'loyalty_points']);

if ($users->count() > 0) {
    echo "📋 Liste complète des utilisateurs:\n";
    echo str_repeat("=", 80) . "\n";

    foreach ($users as $user) {
        echo "👤 ID: {$user->id}\n";
        echo "   📧 Email: {$user->email}\n";
        echo "   👨‍💼 Nom: {$user->name}\n";
        echo "   🎭 Rôle: {$user->role}\n";
        echo "   💎 Points: {$user->loyalty_points}\n";
        echo "   🔑 Mot de passe: password (par défaut)\n";
        echo str_repeat("-", 40) . "\n";
    }

    echo "\n🎓 Utilisateurs étudiants disponibles:\n";
    $students = User::where('role', 'student')->get();

    if ($students->count() > 0) {
        foreach ($students as $student) {
            echo "✅ {$student->name} - {$student->email}\n";
        }
    } else {
        echo "❌ Aucun utilisateur étudiant trouvé.\n";
    }

    echo "\n👑 Utilisateurs admin disponibles:\n";
    $admins = User::where('role', 'admin')->get();

    if ($admins->count() > 0) {
        foreach ($admins as $admin) {
            echo "✅ {$admin->name} - {$admin->email}\n";
        }
    } else {
        echo "❌ Aucun utilisateur admin trouvé.\n";
    }

    echo "\n👷 Utilisateurs employés disponibles:\n";
    $employees = User::where('role', 'employee')->get();

    if ($employees->count() > 0) {
        foreach ($employees as $employee) {
            echo "✅ {$employee->name} - {$employee->email}\n";
        }
    } else {
        echo "❌ Aucun utilisateur employé trouvé.\n";
    }

} else {
    echo "❌ Aucun utilisateur trouvé dans la base de données.\n";
}

echo "\n🎯 Pour vous connecter:\n";
echo "1. Ouvrez: test_complete_api.html\n";
echo "2. Utilisez l'un des emails ci-dessus\n";
echo "3. Mot de passe: password\n";
echo "4. Cliquez sur 'Se connecter'\n";

