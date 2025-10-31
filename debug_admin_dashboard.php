<?php
echo "🔍 Debug - Dashboard Administrateur\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';

// 1. Test connexion admin
echo "1️⃣ Test connexion admin...\n";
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
if (!isset($adminData['user'])) {
    echo "❌ Erreur données admin: " . ($adminData['message'] ?? 'Inconnue') . "\n";
    exit(1);
}

$adminToken = $adminData['token'];
echo "✅ Admin connecté: {$adminData['user']['name']} (Rôle: {$adminData['user']['role']})\n\n";

// 2. Test API dashboard admin
echo "2️⃣ Test API dashboard admin...\n";
$dashboardResponse = file_get_contents($baseUrl . '/admin/dashboard/stats', false, stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken
    ]
]));

if ($dashboardResponse !== false) {
    $dashboardData = json_decode($dashboardResponse, true);
    if (isset($dashboardData['success']) && $dashboardData['success']) {
        echo "✅ API dashboard admin accessible\n";
        echo "   Chiffre d'affaires: " . ($dashboardData['stats']['revenue']['current_month'] ?? 'N/A') . " F\n";
        echo "   Commandes: " . ($dashboardData['stats']['orders']['current_month'] ?? 'N/A') . "\n";
        echo "   Nouveaux clients: " . ($dashboardData['stats']['new_clients'] ?? 'N/A') . "\n";
    } else {
        echo "❌ Erreur API dashboard: " . ($dashboardData['message'] ?? 'Inconnue') . "\n";
    }
} else {
    echo "❌ Erreur réseau API dashboard\n";
}

// 3. Test API menu
echo "\n3️⃣ Test API menu...\n";
$menuResponse = file_get_contents($baseUrl . '/admin/menu', false, stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken
    ]
]));

if ($menuResponse !== false) {
    $menuData = json_decode($menuResponse, true);
    if (isset($menuData['menuItems'])) {
        echo "✅ API menu accessible - " . count($menuData['menuItems']) . " plats\n";
    } else {
        echo "❌ Erreur API menu: " . ($menuData['message'] ?? 'Inconnue') . "\n";
    }
} else {
    echo "❌ Erreur réseau API menu\n";
}

// 4. Test API promotions
echo "\n4️⃣ Test API promotions...\n";
$promotionsResponse = file_get_contents($baseUrl . '/admin/promotions', false, stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken
    ]
]));

if ($promotionsResponse !== false) {
    $promotionsData = json_decode($promotionsResponse, true);
    if (isset($promotionsData['promotions'])) {
        echo "✅ API promotions accessible - " . count($promotionsData['promotions']) . " promotions\n";
    } else {
        echo "❌ Erreur API promotions: " . ($promotionsData['message'] ?? 'Inconnue') . "\n";
    }
} else {
    echo "❌ Erreur réseau API promotions\n";
}

// 5. Test API employés
echo "\n5️⃣ Test API employés...\n";
$employeesResponse = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken
    ]
]));

if ($employeesResponse !== false) {
    $employeesData = json_decode($employeesResponse, true);
    if (isset($employeesData['employees'])) {
        echo "✅ API employés accessible - " . count($employeesData['employees']) . " employés\n";
    } else {
        echo "❌ Erreur API employés: " . ($employeesData['message'] ?? 'Inconnue') . "\n";
    }
} else {
    echo "❌ Erreur réseau API employés\n";
}

// 6. Test API réclamations
echo "\n6️⃣ Test API réclamations...\n";
$complaintsResponse = file_get_contents($baseUrl . '/complaints/all', false, stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken
    ]
]));

if ($complaintsResponse !== false) {
    $complaintsData = json_decode($complaintsResponse, true);
    if (isset($complaintsData['complaints'])) {
        echo "✅ API réclamations accessible - " . count($complaintsData['complaints']) . " réclamations\n";
    } else {
        echo "❌ Erreur API réclamations: " . ($complaintsData['message'] ?? 'Inconnue') . "\n";
    }
} else {
    echo "❌ Erreur réseau API réclamations\n";
}

echo "\n🎯 Diagnostic terminé !\n";
?>
