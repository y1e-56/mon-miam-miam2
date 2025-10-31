<?php
echo "🔧 Test des Routes Correctes\n\n";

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

// 2. Test route admin/employee (AdminController)
echo "2️⃣ Test route admin/employee...\n";
$employeeData = [
    'name' => 'Employé Route Test',
    'email' => 'employe.route@monmiammiam.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'role' => 'employee',
    'phone' => '+237111111111'
];

$createResponse = file_get_contents($baseUrl . '/admin/employee', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Authorization: Bearer ' . $adminToken . "\r\n" . 'Content-Type: application/json',
        'content' => json_encode($employeeData)
    ]
]));

if ($createResponse !== false) {
    $createData = json_decode($createResponse, true);
    if (isset($createData['success']) && $createData['success']) {
        echo "✅ Employé créé via admin/employee: {$createData['employee']['name']} ({$createData['employee']['role']})\n";
    } else {
        echo "❌ Erreur admin/employee: " . ($createData['message'] ?? 'Inconnue') . "\n";
        echo "Réponse complète: " . $createResponse . "\n";
    }
} else {
    echo "❌ Erreur réseau admin/employee\n";
}

// 3. Test route admin/employees (AdminDashboardController)
echo "\n3️⃣ Test route admin/employees...\n";
$employeeData2 = [
    'name' => 'Employé Route Test 2',
    'email' => 'employe.route2@monmiammiam.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'role' => 'employee',
    'phone' => '+237222222222'
];

$createResponse2 = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Authorization: Bearer ' . $adminToken . "\r\n" . 'Content-Type: application/json',
        'content' => json_encode($employeeData2)
    ]
]));

if ($createResponse2 !== false) {
    $createData2 = json_decode($createResponse2, true);
    if (isset($createData2['success']) && $createData2['success']) {
        echo "✅ Employé créé via admin/employees: {$createData2['employee']['name']} ({$createData2['employee']['role']})\n";
    } else {
        echo "❌ Erreur admin/employees: " . ($createData2['message'] ?? 'Inconnue') . "\n";
        echo "Réponse complète: " . $createResponse2 . "\n";
    }
} else {
    echo "❌ Erreur réseau admin/employees\n";
}

// 4. Test création gérant via admin/employees
echo "\n4️⃣ Test création gérant via admin/employees...\n";
$gerantData = [
    'name' => 'Gérant Route Test',
    'email' => 'gerant.route@monmiammiam.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'role' => 'gerant',
    'phone' => '+237333333333'
];

$createResponse3 = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Authorization: Bearer ' . $adminToken . "\r\n" . 'Content-Type: application/json',
        'content' => json_encode($gerantData)
    ]
]));

if ($createResponse3 !== false) {
    $createData3 = json_decode($createResponse3, true);
    if (isset($createData3['success']) && $createData3['success']) {
        echo "✅ Gérant créé via admin/employees: {$createData3['employee']['name']} ({$createData3['employee']['role']})\n";
    } else {
        echo "❌ Erreur création gérant: " . ($createData3['message'] ?? 'Inconnue') . "\n";
        echo "Réponse complète: " . $createResponse3 . "\n";
    }
} else {
    echo "❌ Erreur réseau création gérant\n";
}

// 5. Test de connexion des nouveaux utilisateurs
echo "\n5️⃣ Test de connexion des nouveaux utilisateurs...\n";
$testAccounts = [
    'employe.route@monmiammiam.com' => 'password123',
    'employe.route2@monmiammiam.com' => 'password123',
    'gerant.route@monmiammiam.com' => 'password123'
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
