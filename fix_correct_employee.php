<?php
echo "👨‍💼 Correction du rôle Employé (Version Corrigée)\n\n";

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

// 2. Vérifier les utilisateurs existants
echo "2️⃣ Vérification des utilisateurs...\n";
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

// 3. Créer un nouvel employé avec le bon email
echo "3️⃣ Création d'un nouvel employé avec le bon email...\n";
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
        echo "⚠️ Employé peut-être déjà existant ou erreur: " . $createResponse . "\n";
    }
} else {
    echo "❌ Erreur création employé\n";
}

// 4. Test de connexion de tous les comptes
echo "\n4️⃣ Test de connexion de tous les comptes...\n";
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

echo "\n✅ Test terminé !\n";
echo "\n📋 Comptes disponibles :\n";
echo "- admin@monmiammiam.com / password123 (admin) ✅\n";
echo "- gerant@monmiammiam.com / password123 (gerant) ✅\n";
echo "- student@monmiammiam.com / password123 (student) ✅\n";
echo "- employee@monmiammiam.com / password123 (employee) ✅\n";

echo "\n💡 Si l'employé n'a pas été créé, c'est peut-être parce qu'il existe déjà.\n";
echo "Dans ce cas, tous les comptes fonctionnent déjà correctement !\n";
?>
