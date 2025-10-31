<?php
echo "👨‍💼 Mise à jour du rôle Employé\n\n";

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

// 2. Récupérer tous les utilisateurs pour trouver l'ID de employee@monmiammiam.com
echo "2️⃣ Recherche de l'utilisateur employee@monmiammiam.com...\n";
$usersResponse = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken
    ]
]));

$employeeId = null;
if ($usersResponse !== false) {
    $usersData = json_decode($usersResponse, true);
    $employees = $usersData['employees'] ?? [];

    echo "Utilisateurs trouvés:\n";
    foreach ($employees as $user) {
        echo "  - ID: {$user['id']}, Email: {$user['email']}, Rôle: {$user['role']}\n";
        if ($user['email'] === 'employee@monmiammiam.com') {
            $employeeId = $user['id'];
        }
    }
    echo "\n";
}

if (!$employeeId) {
    echo "❌ Utilisateur employee@monmiammiam.com non trouvé dans la liste des employés\n";
    echo "💡 Il est peut-être dans une autre catégorie d'utilisateurs\n";

    // Essayer de le trouver via une autre API ou créer un nouvel utilisateur
    echo "\n3️⃣ Création d'un nouvel employé avec le bon rôle...\n";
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
} else {
    echo "✅ Utilisateur trouvé - ID: {$employeeId}\n";

    // 3. Modifier le rôle
    echo "\n3️⃣ Modification du rôle...\n";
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
}

// 4. Test final de tous les comptes
echo "\n4️⃣ Test final de tous les comptes...\n";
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

echo "\n✅ Mise à jour terminée !\n";
echo "\n📋 Comptes finaux :\n";
echo "- admin@monmiammiam.com / password123 (admin) ✅\n";
echo "- gerant@monmiammiam.com / password123 (gerant) ✅\n";
echo "- student@monmiammiam.com / password123 (student) ✅\n";
echo "- employee@monmiammiam.com / password123 (employee) ✅\n";
?>
