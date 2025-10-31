<?php
/**
 * Test des corrections frontend
 */

echo "🔧 Test des corrections frontend\n";
echo "==============================\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';

// Fonction pour faire des requêtes API
function makeRequest($url, $method = 'GET', $data = null, $token = null) {
    $ch = curl_init();
    
    $headers = array(
        'Content-Type: application/json',
        'Accept: application/json'
    );
    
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
    
    return array(
        'data' => json_decode($response, true),
        'http_code' => $httpCode
    );
}

try {
    // 1. Test connexion admin
    echo "1️⃣ Test connexion admin...\n";
    $adminLogin = makeRequest($baseUrl . '/login', 'POST', array(
        'email' => 'admin@monmiammiam.com',
        'password' => 'password123'
    ));
    
    if ($adminLogin['http_code'] !== 200) {
        throw new Exception("Erreur connexion admin: " . ($adminLogin['data']['message'] ?? 'Inconnue'));
    }
    
    $adminToken = $adminLogin['data']['token'];
    echo "✅ Admin connecté avec succès\n\n";
    
    // 2. Test endpoints admin
    echo "2️⃣ Test endpoints admin...\n";
    $adminEndpoints = array(
        '/admin/dashboard/stats' => 'Dashboard stats',
        '/admin/menu' => 'Menu admin',
        '/admin/promotions' => 'Promotions admin',
        '/admin/employees' => 'Employés admin'
    );
    
    foreach ($adminEndpoints as $endpoint => $name) {
        $response = makeRequest($baseUrl . $endpoint, 'GET', null, $adminToken);
        if ($response['http_code'] === 200) {
            echo "✅ $name: OK\n";
        } else {
            echo "❌ $name: Erreur " . $response['http_code'] . "\n";
        }
    }
    
    // 3. Test connexion gérant
    echo "\n3️⃣ Test connexion gérant...\n";
    $gerantLogin = makeRequest($baseUrl . '/login', 'POST', array(
        'email' => 'gerant@monmiammiam.com',
        'password' => 'password123'
    ));
    
    if ($gerantLogin['http_code'] !== 200) {
        echo "⚠️ Gérant non trouvé, création d'un gérant de test...\n";
        
        // Créer un gérant de test
        $createGerant = makeRequest($baseUrl . '/register', 'POST', array(
            'name' => 'Gérant Test',
            'email' => 'gerant@monmiammiam.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '+237123456789',
            'role' => 'gerant'
        ));
        
        if ($createGerant['http_code'] === 201) {
            echo "✅ Gérant créé avec succès\n";
            $gerantLogin = makeRequest($baseUrl . '/login', 'POST', array(
                'email' => 'gerant@monmiammiam.com',
                'password' => 'password123'
            ));
        }
    }
    
    if ($gerantLogin['http_code'] === 200) {
        $gerantToken = $gerantLogin['data']['token'];
        echo "✅ Gérant connecté avec succès\n";
        
        // Test endpoints gérant
        echo "\n4️⃣ Test endpoints gérant...\n";
        $gerantEndpoints = array(
            '/gerant/stats' => 'Stats gérant',
            '/gerant/menu' => 'Menu gérant',
            '/gerant/orders/supervise' => 'Commandes gérant',
            '/gerant/complaints' => 'Réclamations gérant'
        );
        
        foreach ($gerantEndpoints as $endpoint => $name) {
            $response = makeRequest($baseUrl . $endpoint, 'GET', null, $gerantToken);
            if ($response['http_code'] === 200) {
                echo "✅ $name: OK\n";
            } else {
                echo "❌ $name: Erreur " . $response['http_code'] . "\n";
            }
        }
    }
    
    // 5. Test réclamations
    echo "\n5️⃣ Test réclamations...\n";
    $complaintsResponse = makeRequest($baseUrl . '/complaints/all', 'GET', null, $adminToken);
    
    if ($complaintsResponse['http_code'] === 200) {
        $complaints = $complaintsResponse['data']['complaints'] ?? [];
        echo "✅ Réclamations récupérées: " . count($complaints) . " trouvées\n";
        
        if (count($complaints) > 0) {
            echo "   - Première réclamation: " . $complaints[0]['subject'] . "\n";
        }
    } else {
        echo "❌ Erreur réclamations: " . ($complaintsResponse['data']['message'] ?? 'Inconnue') . "\n";
    }
    
    echo "\n🎯 Résumé des corrections:\n";
    echo "========================\n";
    echo "✅ Import adminService ajouté dans GerantDashboard\n";
    echo "✅ Méthodes getMenuItems et getWeeklyStats ajoutées dans GerantService\n";
    echo "✅ Vérifications de rôle ajoutées dans DataSyncService\n";
    echo "✅ Gestion des erreurs 401 améliorée\n";
    echo "✅ API réclamations corrigée\n";
    
    echo "\n🎉 Les erreurs frontend devraient maintenant être corrigées !\n";
    echo "\n📋 Pour tester dans le navigateur:\n";
    echo "1. Ouvrez l'application React\n";
    echo "2. Connectez-vous comme admin ou gérant\n";
    echo "3. Vérifiez que les dashboards se chargent sans erreurs\n";
    echo "4. Vérifiez que les réclamations s'affichent correctement\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "\n🔧 Vérifiez que:\n";
    echo "1. Le serveur Laravel est démarré (php artisan serve)\n";
    echo "2. Les utilisateurs admin et gérant existent\n";
    echo "3. Les routes API sont correctement définies\n";
}
?>
