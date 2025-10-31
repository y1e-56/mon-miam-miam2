<?php
echo "👥 Correction de l'API de Création d'Utilisateurs\n\n";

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

// 2. Tester l'API de création d'employé via admin
echo "2️⃣ Test de création d'employé via API admin...\n";
$employeeData = [
    'name' => 'Employé Test Admin',
    'email' => 'employe.test@monmiammiam.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'role' => 'employee'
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
        echo "✅ Employé créé via API admin: {$createData['employee']['name']} ({$createData['employee']['role']})\n";
    } else {
        echo "⚠️ Erreur création employé via admin: " . ($createData['message'] ?? 'Inconnue') . "\n";
    }
} else {
    echo "❌ Erreur réseau création employé via admin\n";
}

// 3. Tester l'API de création de gérant via admin
echo "\n3️⃣ Test de création de gérant via API admin...\n";
$gerantData = [
    'name' => 'Gérant Test Admin',
    'email' => 'gerant.test@monmiammiam.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'role' => 'gerant'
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
        echo "✅ Gérant créé via API admin: {$createData2['employee']['name']} ({$createData2['employee']['role']})\n";
    } else {
        echo "⚠️ Erreur création gérant via admin: " . ($createData2['message'] ?? 'Inconnue') . "\n";
    }
} else {
    echo "❌ Erreur réseau création gérant via admin\n";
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
        } else {
            echo "  ❌ Échec connexion\n";
        }
    } else {
        echo "  ❌ Erreur réseau\n";
    }
}

echo "\n✅ Test terminé !\n";
?>
