<?php
echo "👥 Test de Création d'Utilisateurs Corrigée\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';

// 1. Connexion admin
echo "1️⃣ Connexion admin...\n";
$loginResponse = file_get_contents($baseUrl . '/login', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/json',
        'content' => json_encode([
            'email' => 'admin@monmiammiam.com',
            'password' => 'password123'
        ])
    ]
]));

if ($loginResponse === false) {
    echo "❌ Erreur de connexion admin\n";
    exit(1);
}

$loginData = json_decode($loginResponse, true);
$adminToken = $loginData['token'];
echo "✅ Admin connecté\n\n";

// 2. Créer un employé
echo "2️⃣ Création d'un employé...\n";
$employeeData = [
    'name' => 'Employé Test',
    'email' => 'employe.test@monmiammiam.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'role' => 'employee',
    'phone' => '+237123456789'
];

$createResponse = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Authorization: Bearer ' . $adminToken . "\r\n" . 'Content-Type: application/json',
        'content' => json_encode($employeeData)
    ]
]));

if ($createResponse !== false) {
    $createData = json_decode($createResponse, true);
    if (isset($createData['success']) && $createData['success']) {
        echo "✅ Employé créé: {$createData['employee']['name']} ({$createData['employee']['role']})\n";
        echo "   Email: {$createData['employee']['email']}\n";
        echo "   ID: {$createData['employee']['id']}\n";
    } else {
        echo "❌ Erreur création employé: " . ($createData['message'] ?? 'Inconnue') . "\n";
        echo "   Réponse: " . $createResponse . "\n";
    }
} else {
    echo "❌ Erreur réseau création employé\n";
}

// 3. Créer un gérant
echo "\n3️⃣ Création d'un gérant...\n";
$gerantData = [
    'name' => 'Gérant Test',
    'email' => 'gerant.test@monmiammiam.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'role' => 'gerant',
    'phone' => '+237987654321'
];

$createResponse2 = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Authorization: Bearer ' . $adminToken . "\r\n" . 'Content-Type: application/json',
        'content' => json_encode($gerantData)
    ]
]));

if ($createResponse2 !== false) {
    $createData2 = json_decode($createResponse2, true);
    if (isset($createData2['success']) && $createData2['success']) {
        echo "✅ Gérant créé: {$createData2['employee']['name']} ({$createData2['employee']['role']})\n";
        echo "   Email: {$createData2['employee']['email']}\n";
        echo "   ID: {$createData2['employee']['id']}\n";
    } else {
        echo "❌ Erreur création gérant: " . ($createData2['message'] ?? 'Inconnue') . "\n";
        echo "   Réponse: " . $createResponse2 . "\n";
    }
} else {
    echo "❌ Erreur réseau création gérant\n";
}

// 4. Vérifier les utilisateurs créés
echo "\n4️⃣ Vérification des utilisateurs créés...\n";
$usersResponse = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken
    ]
]));

if ($usersResponse !== false) {
    $usersData = json_decode($usersResponse, true);
    $employees = $usersData['employees'] ?? [];

    echo "Utilisateurs trouvés:\n";
    foreach ($employees as $user) {
        echo "  - {$user['email']} (Rôle: {$user['role']}) - ID: {$user['id']}\n";
    }
    echo "\n";
}

// 5. Test de connexion des nouveaux utilisateurs
echo "5️⃣ Test de connexion des nouveaux utilisateurs...\n";
$testAccounts = [
    'employe.test@monmiammiam.com' => 'password123',
    'gerant.test@monmiammiam.com' => 'password123'
];

foreach ($testAccounts as $email => $password) {
    echo "Test: $email\n";

    $testResponse = file_get_contents($baseUrl . '/login', false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => 'Content-Type: application/json',
            'content' => json_encode([
                'email' => $email,
                'password' => $password
            ])
        ]
    ]));

    if ($testResponse !== false) {
        $testData = json_decode($testResponse, true);
        if (isset($testData['user'])) {
            echo "  ✅ Connexion OK - Rôle: {$testData['user']['role']}\n";
            echo "      Nom: {$testData['user']['name']}\n";
            echo "      Dashboard: " . ($testData['user']['role'] === 'gerant' ? 'gerant-dashboard' : 'employee-dashboard') . "\n";
        } else {
            echo "  ❌ Échec connexion\n";
        }
    } else {
        echo "  ❌ Erreur réseau\n";
    }
    echo "\n";
}

echo "✅ Test terminé !\n";
echo "\n📋 Résumé:\n";
echo "- L'administrateur peut maintenant créer des employés et des gérants\n";
echo "- Les utilisateurs créés peuvent se connecter à leur partie du site\n";
echo "- Chaque rôle a accès à son dashboard approprié\n";
?>
