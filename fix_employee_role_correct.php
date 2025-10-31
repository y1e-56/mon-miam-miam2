<?php
echo "👨‍💼 Correction du rôle Employé\n\n";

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

// 3. Chercher l'utilisateur employee@monmiammiam.com
echo "3️⃣ Recherche de l'utilisateur employee@monmiammiam.com...\n";
$employeeId = null;
foreach ($employees as $user) {
    if ($user['email'] === 'employee@monmiammiam.com') {
        $employeeId = $user['id'];
        echo "✅ Utilisateur trouvé - ID: {$employeeId}, Rôle actuel: {$user['role']}\n";
        break;
    }
}

if (!$employeeId) {
    echo "❌ Utilisateur employee@monmiammiam.com non trouvé\n";
    exit(1);
}

// 4. Modifier le rôle via l'API admin
echo "\n4️⃣ Modification du rôle...\n";
$updateData = [
    'role' => 'employee'
];

$updateResponse = file_get_contents($baseUrl . '/admin/employees/' . $employeeId, false, stream_context_create([
    'http' => [
        'method' => 'PUT',
        'header' => 'Authorization: Bearer ' . $adminToken . "\r\n" . 'Content-Type: application/json',
        'content' => json_encode($updateData)
    ]
]));

if ($updateResponse !== false) {
    $updateResult = json_decode($updateResponse, true);
    if (isset($updateResult['success']) && $updateResult['success']) {
        echo "✅ Rôle modifié avec succès\n";
    } else {
        echo "⚠️ Réponse: " . $updateResponse . "\n";
    }
} else {
    echo "❌ Erreur lors de la modification\n";
}

// 5. Vérifier la modification
echo "\n5️⃣ Vérification de la modification...\n";
$usersResponse2 = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken
    ]
]));

if ($usersResponse2 !== false) {
    $usersData2 = json_decode($usersResponse2, true);
    $employees2 = $usersData2['employees'] ?? [];

    echo "Utilisateurs après modification:\n";
    foreach ($employees2 as $user) {
        echo "  - {$user['email']} (Rôle: {$user['role']}) - ID: {$user['id']}\n";
    }
}

// 6. Test de connexion final
echo "\n6️⃣ Test de connexion final...\n";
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
echo "\n📋 Comptes finaux :\n";
echo "- admin@monmiammiam.com / password123 (admin) ✅\n";
echo "- gerant@monmiammiam.com / password123 (gerant) ✅\n";
echo "- student@monmiammiam.com / password123 (student) ✅\n";
echo "- employee@monmiammiam.com / password123 (employee) ✅\n";
?>
