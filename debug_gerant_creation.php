<?php
echo "🔍 Debug - Création et Connexion Gérant\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';

// 1. Connexion admin
echo "1️⃣ Connexion admin...\n";
$adminResponse = file_get_contents($baseUrl . '/login', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/json',
        'content' => json_encode([
            'email' => 'admin@monmiammiam.com',
            'password' => 'password123'
        ])
    ]
]));

if ($adminResponse === false) {
    echo "❌ Erreur connexion admin\n";
    exit(1);
}

$adminData = json_decode($adminResponse, true);
$adminToken = $adminData['token'];
echo "✅ Admin connecté: {$adminData['user']['name']}\n\n";

// 2. Créer un gérant avec plus de détails
echo "2️⃣ Création d'un gérant détaillé...\n";
$gerantData = [
    'name' => 'Gérant Debug Test',
    'email' => 'gerant.debug@monmiammiam.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'role' => 'gerant',
    'phone' => '+237123456789'
];

$createResponse = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Authorization: Bearer ' . $adminToken . "\r\n" . 'Content-Type: application/json',
        'content' => json_encode($gerantData)
    ]
]));

echo "Réponse création: " . $createResponse . "\n\n";

if ($createResponse !== false) {
    $createData = json_decode($createResponse, true);
    if (isset($createData['success']) && $createData['success']) {
        echo "✅ Gérant créé avec succès\n";
        echo "   ID: {$createData['employee']['id']}\n";
        echo "   Nom: {$createData['employee']['name']}\n";
        echo "   Email: {$createData['employee']['email']}\n";
        echo "   Rôle: {$createData['employee']['role']}\n";
        echo "   Créé: {$createData['employee']['created_at']}\n";
    } else {
        echo "❌ Erreur création: " . ($createData['message'] ?? 'Inconnue') . "\n";
        if (isset($createData['errors'])) {
            echo "   Détails erreurs: " . json_encode($createData['errors']) . "\n";
        }
    }
} else {
    echo "❌ Erreur réseau création\n";
}

// 3. Vérifier la liste des employés
echo "\n3️⃣ Vérification liste des employés...\n";
$employeesResponse = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken
    ]
]));

if ($employeesResponse !== false) {
    $employeesData = json_decode($employeesResponse, true);
    if (isset($employeesData['employees'])) {
        echo "Employés trouvés (" . count($employeesData['employees']) . "):\n";
        foreach ($employeesData['employees'] as $emp) {
            echo "  - {$emp['email']} (Rôle: {$emp['role']}) - ID: {$emp['id']}\n";
        }
    } else {
        echo "❌ Aucun employé trouvé\n";
    }
} else {
    echo "❌ Erreur récupération employés\n";
}

// 4. Test connexion du gérant créé
echo "\n4️⃣ Test connexion du gérant créé...\n";
$gerantLoginResponse = file_get_contents($baseUrl . '/login', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/json',
        'content' => json_encode([
            'email' => 'gerant.debug@monmiammiam.com',
            'password' => 'password123'
        ])
    ]
]));

echo "Réponse connexion: " . $gerantLoginResponse . "\n\n";

if ($gerantLoginResponse !== false) {
    $gerantLoginData = json_decode($gerantLoginResponse, true);
    if (isset($gerantLoginData['user'])) {
        echo "✅ Gérant connecté avec succès\n";
        echo "   Nom: {$gerantLoginData['user']['name']}\n";
        echo "   Email: {$gerantLoginData['user']['email']}\n";
        echo "   Rôle: {$gerantLoginData['user']['role']}\n";
        echo "   Token: " . substr($gerantLoginData['token'], 0, 20) . "...\n";

        $gerantToken = $gerantLoginData['token'];

        // 5. Test accès API gérant
        echo "\n5️⃣ Test accès API gérant...\n";
        $apiResponse = file_get_contents($baseUrl . '/gerant/stats', false, stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => 'Authorization: Bearer ' . $gerantToken
            ]
        ]));

        echo "Réponse API gérant: " . $apiResponse . "\n\n";

        if ($apiResponse !== false) {
            $apiData = json_decode($apiResponse, true);
            if (isset($apiData['total_revenue'])) {
                echo "✅ API gérant accessible\n";
                echo "   Chiffre d'affaires: {$apiData['total_revenue']} F\n";
                echo "   Commandes: {$apiData['total_orders']}\n";
            } else {
                echo "⚠️ API gérant accessible mais données manquantes\n";
                echo "   Réponse: " . json_encode($apiData) . "\n";
            }
        } else {
            echo "❌ Erreur accès API gérant\n";
        }

        // 6. Test accès dashboard admin (pour voir si c'est un problème de permissions)
        echo "\n6️⃣ Test accès dashboard admin avec token gérant...\n";
        $adminApiResponse = file_get_contents($baseUrl . '/admin/dashboard/stats', false, stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => 'Authorization: Bearer ' . $gerantToken
            ]
        ]));

        echo "Réponse API admin: " . $adminApiResponse . "\n\n";

        if ($adminApiResponse !== false) {
            $adminApiData = json_decode($adminApiResponse, true);
            if (isset($adminApiData['stats'])) {
                echo "✅ API admin accessible avec token gérant\n";
            } else {
                echo "⚠️ API admin accessible mais données manquantes\n";
            }
        } else {
            echo "❌ Erreur accès API admin avec token gérant\n";
        }

    } else {
        echo "❌ Erreur connexion gérant: " . ($gerantLoginData['message'] ?? 'Inconnue') . "\n";
    }
} else {
    echo "❌ Erreur réseau connexion gérant\n";
}

// 7. Comparaison avec gérant par défaut
echo "\n7️⃣ Comparaison avec gérant par défaut...\n";
$defaultGerantResponse = file_get_contents($baseUrl . '/login', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/json',
        'content' => json_encode([
            'email' => 'gerant@monmiammiam.com',
            'password' => 'password123'
        ])
    ]
]));

if ($defaultGerantResponse !== false) {
    $defaultGerantData = json_decode($defaultGerantResponse, true);
    if (isset($defaultGerantData['user'])) {
        echo "✅ Gérant par défaut connecté\n";
        echo "   Nom: {$defaultGerantData['user']['name']}\n";
        echo "   Email: {$defaultGerantData['user']['email']}\n";
        echo "   Rôle: {$defaultGerantData['user']['role']}\n";

        // Test API avec gérant par défaut
        $defaultApiResponse = file_get_contents($baseUrl . '/gerant/stats', false, stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => 'Authorization: Bearer ' . $defaultGerantData['token']
            ]
        ]));

        echo "   API gérant par défaut: " . ($defaultApiResponse !== false ? "✅ OK" : "❌ Erreur") . "\n";
    } else {
        echo "❌ Erreur connexion gérant par défaut\n";
    }
} else {
    echo "❌ Erreur réseau gérant par défaut\n";
}

echo "\n🎯 Diagnostic terminé !\n";
?>
