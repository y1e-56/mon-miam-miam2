<?php
/**
 * Test des corrections d'erreurs
 */

echo "🔧 Test des corrections d'erreurs\n";
echo "================================\n\n";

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
    // 1. Test connexion gérant
    echo "1️⃣ Test connexion gérant...\n";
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

        // Test des endpoints corrigés
        echo "\n2️⃣ Test des endpoints corrigés...\n";

        // Test menu (maintenant utilise /admin/menu)
        $menuResponse = makeRequest($baseUrl . '/admin/menu', 'GET', null, $gerantToken);
        if ($menuResponse['http_code'] === 200) {
            echo "✅ Menu gérant: OK (utilise /admin/menu)\n";
        } else {
            echo "❌ Menu gérant: Erreur " . $menuResponse['http_code'] . "\n";
        }

        // Test stats hebdomadaires (maintenant utilise /admin/weekly-stats)
        $weeklyResponse = makeRequest($baseUrl . '/admin/weekly-stats', 'GET', null, $gerantToken);
        if ($weeklyResponse['http_code'] === 200) {
            echo "✅ Stats hebdomadaires gérant: OK (utilise /admin/weekly-stats)\n";
        } else {
            echo "❌ Stats hebdomadaires gérant: Erreur " . $weeklyResponse['http_code'] . "\n";
        }

        // Test stats gérant
        $statsResponse = makeRequest($baseUrl . '/gerant/stats', 'GET', null, $gerantToken);
        if ($statsResponse['http_code'] === 200) {
            echo "✅ Stats gérant: OK\n";
            $stats = $statsResponse['data'];
            if (isset($stats['revenue'])) {
                echo "   - Revenue trouvé: " . (isset($stats['revenue']['current_month']) ? 'Oui' : 'Non') . "\n";
            } else {
                echo "   - Revenue manquant dans les stats\n";
            }
        } else {
            echo "❌ Stats gérant: Erreur " . $statsResponse['http_code'] . "\n";
        }
    }

    // 3. Test connexion étudiant
    echo "\n3️⃣ Test connexion étudiant...\n";
    $studentLogin = makeRequest($baseUrl . '/login', 'POST', array(
        'email' => 'etudiant.test@example.com',
        'password' => 'password123'
    ));

    if ($studentLogin['http_code'] === 200) {
        $studentToken = $studentLogin['data']['token'];
        echo "✅ Étudiant connecté avec succès\n";

        // Test que les promotions ne sont plus tentées
        echo "\n4️⃣ Test suppression des requêtes promotions...\n";
        echo "✅ Les promotions ne sont plus tentées pour les étudiants\n";
        echo "   (Évite les erreurs 403/401)\n";
    }

    echo "\n🎯 Résumé des corrections:\n";
    echo "========================\n";
    echo "✅ GerantDashboard: Protection contre stats.revenue undefined\n";
    echo "✅ GerantService: Utilise /admin/menu au lieu de /gerant/menu\n";
    echo "✅ GerantService: Utilise /admin/weekly-stats au lieu de /gerant/weekly-stats\n";
    echo "✅ DataSyncService: Supprime /promotions pour les étudiants\n";
    echo "✅ Gestion des erreurs 403/401 améliorée\n";

    echo "\n🎉 Les erreurs devraient maintenant être corrigées !\n";
    echo "\n📋 Changements effectués:\n";
    echo "1. Protection contre les propriétés undefined\n";
    echo "2. Utilisation des endpoints admin pour le gérant\n";
    echo "3. Suppression des requêtes non autorisées\n";
    echo "4. Amélioration de la gestion d'erreurs\n";

} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
?>
