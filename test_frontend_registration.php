<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🧪 Test complet de l'inscription...\n\n";

// Test des données d'inscription
$testData = [
    'name' => 'Test Inscription Frontend',
    'email' => 'test.inscription@frontend.com',
    'password' => 'Password123',
    'password_confirmation' => 'Password123',
    'phone' => '+237 6XX XXX XXX'
];

echo "📝 Données de test:\n";
foreach ($testData as $key => $value) {
    echo "   {$key}: {$value}\n";
}
echo "\n";

// Supprimer l'utilisateur s'il existe déjà
use App\Models\User;
$existingUser = User::where('email', $testData['email'])->first();
if ($existingUser) {
    echo "⚠️ Utilisateur existe déjà, suppression...\n";
    $existingUser->delete();
}

// Test de l'API d'inscription
use Illuminate\Support\Facades\Http;

echo "🌐 Test de l'API d'inscription...\n";

try {
    $response = Http::post('http://localhost:8000/api/register', $testData);

    echo "📊 Status Code: " . $response->status() . "\n";
    echo "📄 Response Body:\n";
    echo json_encode($response->json(), JSON_PRETTY_PRINT) . "\n\n";

    if ($response->successful()) {
        $data = $response->json();

        if (isset($data['user']) && isset($data['token'])) {
            echo "✅ Inscription réussie!\n";
            echo "   👤 Utilisateur: {$data['user']['name']}\n";
            echo "   📧 Email: {$data['user']['email']}\n";
            echo "   🎭 Rôle: {$data['user']['role']}\n";
            echo "   💎 Points: {$data['user']['loyalty_points']}\n";
            echo "   🔑 Token: " . substr($data['token'], 0, 20) . "...\n";

            // Vérifier que l'utilisateur existe en base
            $user = User::find($data['user']['id']);
            if ($user) {
                echo "✅ Utilisateur créé en base de données\n";
                echo "   Rôle en base: {$user->role}\n";
            } else {
                echo "❌ Utilisateur non trouvé en base de données\n";
            }
        } else {
            echo "❌ Réponse API invalide\n";
        }
    } else {
        echo "❌ Erreur API: " . $response->body() . "\n";
    }

} catch (Exception $e) {
    echo "❌ Erreur lors du test: " . $e->getMessage() . "\n";
}

echo "\n🎯 Pour tester l'inscription via le frontend:\n";
echo "1. Ouvrez: http://localhost:3001\n";
echo "2. Cliquez sur 'S'inscrire'\n";
echo "3. Utilisez les données ci-dessus\n";
echo "4. Vous devriez être redirigé vers le dashboard étudiant\n";

