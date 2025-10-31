<?php
echo "🔧 Test Direct Suppression Admin\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';
$adminEmail = 'admin@monmiammiam.com';
$adminPassword = 'password123';

// Fonction pour faire des requêtes
function makeRequest($url, $method = 'GET', $data = null, $token = null) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

    $headers = ['Accept: application/json'];
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }
    if ($data) {
        $headers[] = 'Content-Type: application/json';
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'code' => $httpCode,
        'data' => json_decode($response, true)
    ];
}

try {
    // 1. Connexion admin
    echo "1️⃣ Connexion admin...\n";
    $loginResponse = makeRequest($baseUrl . '/login', 'POST', [
        'email' => $adminEmail,
        'password' => $adminPassword
    ]);

    if ($loginResponse['code'] !== 200) {
        echo "❌ Erreur connexion: " . ($loginResponse['data']['message'] ?? 'Inconnue') . "\n";
        exit(1);
    }

    $token = $loginResponse['data']['token'];
    echo "✅ Admin connecté\n\n";

    // 2. Lister les plats
    echo "2️⃣ Liste des plats...\n";
    $menuResponse = makeRequest($baseUrl . '/admin/menu', 'GET', null, $token);

    if ($menuResponse['code'] !== 200) {
        echo "❌ Erreur récupération menu: " . ($menuResponse['data']['message'] ?? 'Inconnue') . "\n";
        exit(1);
    }

    $menuItems = $menuResponse['data']['menu_items'] ?? [];
    echo "✅ " . count($menuItems) . " plats trouvés\n";

    // Si pas de plats, en créer un pour tester
    if (count($menuItems) === 0) {
        echo "\n2.5️⃣ Création d'un plat de test...\n";
        $createItemResponse = makeRequest($baseUrl . '/admin/menu', 'POST', [
            'name' => 'Plat Test Suppression',
            'description' => 'Plat créé pour tester la suppression',
            'price' => 1500,
            'category' => 'Test',
            'is_available' => true
        ], $token);

        if ($createItemResponse['code'] === 200) {
            echo "✅ Plat de test créé\n";
            $menuItems = [$createItemResponse['data']['menu_item']];
        } else {
            echo "❌ Erreur création plat: " . ($createItemResponse['data']['message'] ?? 'Inconnue') . "\n";
        }
    }

    if (count($menuItems) > 0) {
        $firstItem = $menuItems[0];
        echo "   - Premier plat: " . $firstItem['name'] . " (ID: " . $firstItem['id'] . ")\n";

        // 3. Tester suppression plat
        echo "\n3️⃣ Test suppression plat...\n";
        $deleteItemResponse = makeRequest($baseUrl . '/admin/menu-items/' . $firstItem['id'], 'DELETE', null, $token);

        if ($deleteItemResponse['code'] === 200) {
            echo "✅ Suppression plat réussie: " . $deleteItemResponse['data']['message'] . "\n";
        } else {
            echo "❌ Erreur suppression plat: " . ($deleteItemResponse['data']['message'] ?? 'Inconnue') . "\n";
        }
    }

    // 4. Lister les promotions
    echo "\n4️⃣ Liste des promotions...\n";
    $promotionsResponse = makeRequest($baseUrl . '/admin/promotions', 'GET', null, $token);

    if ($promotionsResponse['code'] !== 200) {
        echo "❌ Erreur récupération promotions: " . ($promotionsResponse['data']['message'] ?? 'Inconnue') . "\n";
    } else {
        $promotions = $promotionsResponse['data']['promotions'];
        echo "✅ " . count($promotions) . " promotions trouvées\n";

        if (count($promotions) > 0) {
            $firstPromo = $promotions[0];
            echo "   - Première promotion: " . $firstPromo['nom_promotion'] . " (ID: " . $firstPromo['id'] . ")\n";

            // 5. Tester suppression promotion
            echo "\n5️⃣ Test suppression promotion...\n";
            $deletePromoResponse = makeRequest($baseUrl . '/admin/promotions/' . $firstPromo['id'], 'DELETE', null, $token);

            if ($deletePromoResponse['code'] === 200) {
                echo "✅ Suppression promotion réussie: " . $deletePromoResponse['data']['message'] . "\n";
            } else {
                echo "❌ Erreur suppression promotion: " . ($deletePromoResponse['data']['message'] ?? 'Inconnue') . "\n";
            }
        }
    }

    // 6. Lister les employés
    echo "\n6️⃣ Liste des employés...\n";
    $employeesResponse = makeRequest($baseUrl . '/admin/employees', 'GET', null, $token);

    if ($employeesResponse['code'] !== 200) {
        echo "❌ Erreur récupération employés: " . ($employeesResponse['data']['message'] ?? 'Inconnue') . "\n";
    } else {
        $employees = $employeesResponse['data']['employees'];
        echo "✅ " . count($employees) . " employés trouvés\n";

        if (count($employees) > 0) {
            $firstEmployee = $employees[0];
            echo "   - Premier employé: " . $firstEmployee['name'] . " (ID: " . $firstEmployee['id'] . ")\n";

            // 7. Tester suppression employé
            echo "\n7️⃣ Test suppression employé...\n";
            $deleteEmployeeResponse = makeRequest($baseUrl . '/admin/employees/' . $firstEmployee['id'], 'DELETE', null, $token);

            if ($deleteEmployeeResponse['code'] === 200) {
                echo "✅ Suppression employé réussie: " . $deleteEmployeeResponse['data']['message'] . "\n";
            } else {
                echo "❌ Erreur suppression employé: " . ($deleteEmployeeResponse['data']['message'] ?? 'Inconnue') . "\n";
            }
        }
    }

    echo "\n✅ Test suppression terminé !\n";
    echo "\n📊 Résumé:\n";
    echo "- Suppression plats: " . (isset($deleteItemResponse) && $deleteItemResponse['code'] === 200 ? "✅ OK" : "❌ Erreur") . "\n";
    echo "- Suppression promotions: " . (isset($deletePromoResponse) && $deletePromoResponse['code'] === 200 ? "✅ OK" : "❌ Erreur") . "\n";
    echo "- Suppression employés: " . (isset($deleteEmployeeResponse) && $deleteEmployeeResponse['code'] === 200 ? "✅ OK" : "❌ Erreur") . "\n";

} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
?>
