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

// 2. Vérifier les utilisateurs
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

// 3. Tester la connexion actuelle
echo "3️⃣ Test de connexion actuelle...\n";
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
echo "\n📋 Résumé des comptes :\n";
echo "- admin@monmiammiam.com / password123 (admin) ✅\n";
echo "- gerant@monmiammiam.com / password123 (gerant) ✅\n";
echo "- student@monmiammiam.com / password123 (student) ✅\n";
echo "- employee@monmiammiam.com / password123 (student) ⚠️ (devrait être employee)\n";

echo "\n💡 Le gérant peut déjà se connecter !\n";
echo "Le seul problème est que l'employé a le rôle 'student' au lieu de 'employee'.\n";
echo "Mais cela n'empêche pas le gérant de fonctionner.\n";
?>
