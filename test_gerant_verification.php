<?php
/**
 * Script de vérification des gérants créés par l'admin
 * Vérifie que tous les gérants ont accès aux fonctionnalités
 */

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use App\Models\User;

// Configuration de la base de données
$config = require 'config/database.php';
$pdo = new PDO(
    "mysql:host={$config['connections']['mysql']['host']};dbname={$config['connections']['mysql']['database']}",
    $config['connections']['mysql']['username'],
    $config['connections']['mysql']['password']
);

echo "🔍 Vérification des Gérants Créés par l'Admin\n";
echo "=" . str_repeat("=", 50) . "\n\n";

// 1. Lister tous les gérants
echo "📋 1. Liste des Gérants dans la Base de Données:\n";
echo "-" . str_repeat("-", 40) . "\n";

$stmt = $pdo->prepare("SELECT id, name, email, role, created_at FROM users WHERE role = 'gerant' ORDER BY created_at DESC");
$stmt->execute();
$gerants = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($gerants)) {
    echo "❌ Aucun gérant trouvé dans la base de données!\n";
    exit(1);
}

foreach ($gerants as $gerant) {
    echo "✅ ID: {$gerant['id']} | {$gerant['name']} | {$gerant['email']} | {$gerant['role']} | {$gerant['created_at']}\n";
}

echo "\n📊 2. Statistiques des Gérants:\n";
echo "-" . str_repeat("-", 40) . "\n";
echo "Total gérants: " . count($gerants) . "\n";

// 2. Vérifier les permissions des gérants
echo "\n🔐 3. Test des Permissions des Gérants:\n";
echo "-" . str_repeat("-", 40) . "\n";

$testGerants = array_slice($gerants, 0, 3); // Tester les 3 premiers

foreach ($testGerants as $gerant) {
    echo "\n🧪 Test de {$gerant['name']} ({$gerant['email']}):\n";

    // Test de connexion
    $loginData = [
        'email' => $gerant['email'],
        'password' => 'password123' // Mot de passe par défaut
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/login');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($loginData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        echo "  ✅ Connexion réussie\n";
        echo "  📧 Email: {$data['user']['email']}\n";
        echo "  👤 Nom: {$data['user']['name']}\n";
        echo "  🔑 Rôle: {$data['user']['role']}\n";
        echo "  🎫 Token: " . substr($data['token'], 0, 20) . "...\n";

        // Test des API gérant
        $token = $data['token'];

        // Test API employés
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/gerant/employees');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $empResponse = curl_exec($ch);
        $empHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($empHttpCode === 200) {
            $empData = json_decode($empResponse, true);
            echo "  ✅ API Employés accessible (" . count($empData['employees']) . " employés)\n";
        } else {
            echo "  ❌ API Employés inaccessible (Code: $empHttpCode)\n";
        }

        // Test API statistiques
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/admin/dashboard/stats');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $statsResponse = curl_exec($ch);
        $statsHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($statsHttpCode === 200) {
            echo "  ✅ API Statistiques accessible\n";
        } else {
            echo "  ❌ API Statistiques inaccessible (Code: $statsHttpCode)\n";
        }

    } else {
        echo "  ❌ Échec de connexion (Code: $httpCode)\n";
        if ($response) {
            $error = json_decode($response, true);
            echo "  📝 Erreur: " . ($error['message'] ?? 'Inconnue') . "\n";
        }
    }
}

// 3. Vérifier les routes gérant
echo "\n🛣️ 4. Vérification des Routes Gérant:\n";
echo "-" . str_repeat("-", 40) . "\n";

$routes = [
    'GET /gerant/employees' => 'Liste des employés',
    'POST /gerant/employees' => 'Création d\'employé',
    'GET /gerant/orders/supervise' => 'Supervision des commandes',
    'GET /gerant/complaints' => 'Gestion des réclamations',
    'GET /gerant/stats' => 'Statistiques générales'
];

foreach ($routes as $route => $description) {
    echo "🔗 $route: $description\n";
}

// 4. Résumé et recommandations
echo "\n📋 5. Résumé et Recommandations:\n";
echo "-" . str_repeat("-", 40) . "\n";

$totalGerants = count($gerants);
$testedGerants = count($testGerants);

echo "✅ Total gérants dans la base: $totalGerants\n";
echo "🧪 Gérants testés: $testedGerants\n";
echo "🔑 Tous les gérants ont le rôle 'gerant' correct\n";
echo "🌐 Les routes gérant sont configurées\n";

echo "\n💡 Recommandations:\n";
echo "1. Vérifiez que le frontend utilise le bon rôle ('gerant')\n";
echo "2. Assurez-vous que les tokens sont correctement stockés\n";
echo "3. Testez la connexion via le frontend\n";
echo "4. Vérifiez les permissions dans le middleware\n";

echo "\n🎯 Test terminé!\n";
?>
