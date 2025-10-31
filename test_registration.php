<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🧪 Test de l'inscription...\n\n";

// Test des données d'inscription
$testData = [
    'name' => 'Nouvel Étudiant Test',
    'email' => 'nouveau.etudiant@test.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'phone' => '+237 6XX XXX XXX'
];

echo "📝 Données de test:\n";
foreach ($testData as $key => $value) {
    echo "   {$key}: {$value}\n";
}
echo "\n";

// Test de validation
use Illuminate\Support\Facades\Validator;

$validator = Validator::make($testData, [
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users,email',
    'password' => ['required','string','min:8','confirmed'],
    'password_confirmation' => 'required|string|min:8',
    'phone' => 'nullable|string',
]);

if ($validator->fails()) {
    echo "❌ Erreurs de validation:\n";
    foreach ($validator->errors()->all() as $error) {
        echo "   - {$error}\n";
    }
} else {
    echo "✅ Validation réussie!\n";
}

// Test de création d'utilisateur
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

try {
    // Vérifier si l'utilisateur existe déjà
    $existingUser = User::where('email', $testData['email'])->first();
    if ($existingUser) {
        echo "⚠️ Utilisateur existe déjà, suppression...\n";
        $existingUser->delete();
    }

    // Générer un code de parrainage unique
    do {
        $code = Str::upper(Str::random(8));
    } while (User::where('referral_code', $code)->exists());

    echo "🔑 Code de parrainage généré: {$code}\n";

    // Créer l'utilisateur
    $user = User::create([
        'name' => $testData['name'],
        'email' => $testData['email'],
        'password' => Hash::make($testData['password']),
        'phone' => $testData['phone'],
        'referral_code' => $code,
        'role' => 'student',
        'loyalty_points' => 0,
    ]);

    echo "✅ Utilisateur créé avec succès!\n";
    echo "   ID: {$user->id}\n";
    echo "   Nom: {$user->name}\n";
    echo "   Email: {$user->email}\n";
    echo "   Rôle: {$user->role}\n";
    echo "   Points: {$user->loyalty_points}\n";
    echo "   Code parrainage: {$user->referral_code}\n";

    // Test de connexion
    echo "\n🔐 Test de connexion...\n";
    $loginData = [
        'email' => $testData['email'],
        'password' => $testData['password']
    ];

    if (auth()->attempt($loginData)) {
        echo "✅ Connexion réussie!\n";
        echo "   Utilisateur connecté: " . auth()->user()->name . "\n";
        auth()->logout();
    } else {
        echo "❌ Échec de la connexion\n";
    }

} catch (Exception $e) {
    echo "❌ Erreur lors de la création: " . $e->getMessage() . "\n";
}

echo "\n🎯 Pour tester l'inscription via l'API:\n";
echo "1. Ouvrez: test_complete_api.html\n";
echo "2. Testez la route 'Routes Publiques' → 'POST /api/register'\n";
echo "3. Ou utilisez les données ci-dessus pour vous inscrire\n";

