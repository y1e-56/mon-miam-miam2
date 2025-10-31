<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;

echo "🎮 Test de l'API des mini-jeux...\n\n";

try {
    // 1. Trouver un utilisateur avec des points
    $user = User::where('loyalty_points', '>', 0)->first();

    if (!$user) {
        echo "❌ Aucun utilisateur avec des points trouvé\n";
        exit;
    }

    echo "✅ Utilisateur trouvé : {$user->name} (ID: {$user->id}, Points: {$user->loyalty_points})\n";

    // 2. Créer un token pour cet utilisateur
    $token = $user->createToken('test-token')->plainTextToken;
    echo "✅ Token créé : " . substr($token, 0, 20) . "...\n";

    // 3. Tester l'API spin-wheel
    echo "\n🎯 Test de l'API spin-wheel...\n";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/games/spin-wheel');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Bearer ' . $token
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([]));

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    echo "Code HTTP : $httpCode\n";
    echo "Réponse : $response\n";

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        if ($data['success']) {
            echo "✅ API spin-wheel fonctionne !\n";
            echo "   - Résultat : {$data['result']['label']}\n";
            echo "   - Points gagnés : {$data['points_won']}\n";
            echo "   - Points nets : {$data['net_points']}\n";
            echo "   - Nouveau solde : {$data['new_balance']}\n";
        } else {
            echo "❌ API spin-wheel a échoué : {$data['message']}\n";
        }
    } else {
        echo "❌ Erreur HTTP : $httpCode\n";
    }

    // 4. Tester l'API chef-quiz
    echo "\n🎯 Test de l'API chef-quiz...\n";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/games/chef-quiz');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Bearer ' . $token
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'score' => 8,
        'total_questions' => 10
    ]));

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    echo "Code HTTP : $httpCode\n";
    echo "Réponse : $response\n";

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        if ($data['success']) {
            echo "✅ API chef-quiz fonctionne !\n";
            echo "   - Score : {$data['score']}/{$data['total_questions']}\n";
            echo "   - Pourcentage : {$data['percentage']}%\n";
            echo "   - Points gagnés : {$data['points_won']}\n";
            echo "   - Points nets : {$data['net_points']}\n";
            echo "   - Nouveau solde : {$data['new_balance']}\n";
        } else {
            echo "❌ API chef-quiz a échoué : {$data['message']}\n";
        }
    } else {
        echo "❌ Erreur HTTP : $httpCode\n";
    }

    // 5. Vérifier l'historique des jeux
    echo "\n🎯 Test de l'historique des jeux...\n";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/games/history');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'Authorization: Bearer ' . $token
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    echo "Code HTTP : $httpCode\n";
    echo "Réponse : $response\n";

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        if ($data['success']) {
            echo "✅ API historique fonctionne !\n";
            echo "   - Total des jeux : {$data['total_games']}\n";
            echo "   - Historique : " . count($data['history']) . " entrées\n";
        } else {
            echo "❌ API historique a échoué : {$data['message']}\n";
        }
    } else {
        echo "❌ Erreur HTTP : $httpCode\n";
    }

    echo "\n✅ Tests terminés !\n";

} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
}
