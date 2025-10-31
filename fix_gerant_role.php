<?php
echo "👨‍💼 Correction du rôle Gérant\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';

// 1. D'abord, connectons-nous en tant qu'admin pour vérifier les utilisateurs
echo "1️⃣ Connexion admin pour vérifier les utilisateurs...\n";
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

// 2. Vérifier les utilisateurs existants
echo "2️⃣ Vérification des utilisateurs existants...\n";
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
        echo "  - {$user['email']} (Rôle: {$user['role']})\n";
    }
    echo "\n";
}

// 3. Créer un gérant correct
echo "3️⃣ Création d'un gérant correct...\n";
$gerantData = [
    'name' => 'Gérant Principal',
    'email' => 'gerant@monmiammiam.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'role' => 'gerant'
];

$createResponse = file_get_contents($baseUrl . '/register', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/json',
        'content' => json_encode($gerantData)
    ]
]));

if ($createResponse !== false) {
    $createData = json_decode($createResponse, true);
    if (isset($createData['user'])) {
        echo "✅ Gérant créé: {$createData['user']['name']} ({$createData['user']['role']})\n";
    } else {
        echo "⚠️ Gérant peut-être déjà existant\n";
    }
} else {
    echo "❌ Erreur création gérant\n";
}

// 4. Créer un employé correct
echo "\n4️⃣ Création d'un employé correct...\n";
$employeeData = [
    'name' => 'Employé Principal',
    'email' => 'employee@monmiammiam.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'role' => 'employee'
];

$createResponse = file_get_contents($baseUrl . '/register', false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/json',
        'content' => json_encode($employeeData)
    ]
]));

if ($createResponse !== false) {
    $createData = json_decode($createResponse, true);
    if (isset($createData['user'])) {
        echo "✅ Employé créé: {$createData['user']['name']} ({$createData['user']['role']})\n";
    } else {
        echo "⚠️ Employé peut-être déjà existant\n";
    }
} else {
    echo "❌ Erreur création employé\n";
}

// 5. Tester la connexion de tous les rôles
echo "\n5️⃣ Test de connexion de tous les rôles...\n";
$testAccounts = [
    'admin@monmiammiam.com' => 'password123',
    'gerant@monmiammiam.com' => 'password123',
    'student@monmiammiam.com' => 'password123',
    'employee@monmiammiam.com' => 'password123'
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

echo "\n✅ Correction terminée !\n";
echo "\n📋 Comptes disponibles :\n";
echo "- admin@monmiammiam.com / password123 (admin)\n";
echo "- gerant@monmiammiam.com / password123 (gerant)\n";
echo "- student@monmiammiam.com / password123 (student)\n";
echo "- employee@monmiammiam.com / password123 (employee)\n";
?>
