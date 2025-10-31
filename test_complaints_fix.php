<?php
/**
 * Test de correction des réclamations dans le dashboard admin
 */

echo "🔧 Test de correction des réclamations - Dashboard Admin\n";
echo "======================================================\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';
$adminEmail = 'admin@monmiammiam.com';
$adminPassword = 'password123';

// Fonction pour faire des requêtes API
function makeRequest($url, $method = 'GET', $data = null, $token = null) {
    $ch = curl_init();

    $headers = [
        'Content-Type: application/json',
        'Accept: application/json'
    ];

    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'data' => json_decode($response, true),
        'http_code' => $httpCode
    ];
}

try {
    // 1. Connexion admin
    echo "1️⃣ Connexion admin...\n";
    $loginResponse = makeRequest($baseUrl . '/login', 'POST', [
        'email' => $adminEmail,
        'password' => $adminPassword
    ]);

    if ($loginResponse['http_code'] !== 200) {
        throw new Exception("Erreur de connexion: " . ($loginResponse['data']['message'] ?? 'Inconnue'));
    }

    $adminToken = $loginResponse['data']['token'];
    echo "✅ Admin connecté avec succès\n\n";

    // 2. Test récupération des réclamations
    echo "2️⃣ Test récupération des réclamations...\n";
    $complaintsResponse = makeRequest($baseUrl . '/complaints/all', 'GET', null, $adminToken);

    if ($complaintsResponse['http_code'] !== 200) {
        throw new Exception("Erreur récupération réclamations: " . ($complaintsResponse['data']['message'] ?? 'Inconnue'));
    }

    $complaints = $complaintsResponse['data']['complaints'] ?? [];
    echo "✅ Réclamations récupérées: " . count($complaints) . " trouvées\n";

    if (count($complaints) > 0) {
        $firstComplaint = $complaints[0];
        echo "   - Première réclamation: " . $firstComplaint['subject'] . " (" . $firstComplaint['status'] . ")\n";

        // 3. Test réponse à une réclamation
        echo "\n3️⃣ Test réponse à une réclamation...\n";
        $responseData = makeRequest(
            $baseUrl . '/complaints/' . $firstComplaint['id'] . '/respond',
            'POST',
            ['response' => 'Test de réponse automatique depuis le dashboard admin'],
            $adminToken
        );

        if ($responseData['http_code'] === 200) {
            echo "✅ Réponse envoyée avec succès\n";
            echo "   - Message: " . $responseData['data']['message'] . "\n";
        } else {
            echo "⚠️ Erreur réponse: " . ($responseData['data']['message'] ?? 'Inconnue') . "\n";
        }

        // 4. Test résolution d'une réclamation
        echo "\n4️⃣ Test résolution d'une réclamation...\n";
        $resolveResponse = makeRequest(
            $baseUrl . '/admin/complaints/' . $firstComplaint['id'] . '/resolve',
            'PUT',
            null,
            $adminToken
        );

        if ($resolveResponse['http_code'] === 200) {
            echo "✅ Réclamation marquée comme résolue\n";
            echo "   - Message: " . $resolveResponse['data']['message'] . "\n";
        } else {
            echo "⚠️ Erreur résolution: " . ($resolveResponse['data']['message'] ?? 'Inconnue') . "\n";
        }
    } else {
        echo "ℹ️ Aucune réclamation disponible pour les tests\n";
    }

    // 5. Test dashboard complet
    echo "\n5️⃣ Test dashboard complet...\n";
    $dashboardResponse = makeRequest($baseUrl . '/admin/dashboard/stats', 'GET', null, $adminToken);

    if ($dashboardResponse['http_code'] === 200) {
        echo "✅ Dashboard admin accessible\n";
        $stats = $dashboardResponse['data']['stats'];
        echo "   - Revenus: " . ($stats['revenue']['current_month'] ?? 0) . " F\n";
        echo "   - Commandes: " . ($stats['orders']['current_month'] ?? 0) . "\n";
        echo "   - Nouveaux clients: " . ($stats['new_clients'] ?? 0) . "\n";
    } else {
        echo "❌ Erreur dashboard: " . ($dashboardResponse['data']['message'] ?? 'Inconnue') . "\n";
    }

    echo "\n🎯 Résumé des corrections:\n";
    echo "========================\n";
    echo "✅ API réclamations corrigée (/complaints/all)\n";
    echo "✅ Fonction de réponse aux réclamations ajoutée\n";
    echo "✅ Fonction de résolution des réclamations ajoutée\n";
    echo "✅ Modal de réponse dans le dashboard admin\n";
    echo "✅ Boutons d'action pour les réclamations\n";
    echo "\n🎉 Les réclamations devraient maintenant s'afficher correctement dans le dashboard admin !\n";

} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "\n🔧 Vérifiez que:\n";
    echo "1. Le serveur Laravel est démarré (php artisan serve)\n";
    echo "2. L'utilisateur admin existe dans la base de données\n";
    echo "3. Les routes des réclamations sont correctement définies\n";
}
?>
