<?php
echo "🔧 Correction Finale du Rôle Employé\n\n";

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

// 2. Récupérer tous les utilisateurs
echo "2️⃣ Récupération des utilisateurs...\n";
$usersResponse = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken
    ]
]));

if ($usersResponse === false) {
    echo "❌ Erreur récupération utilisateurs\n";
    exit(1);
}

$usersData = json_decode($usersResponse, true);
$employees = $usersData['employees'] ?? [];

echo "Utilisateurs trouvés:\n";
foreach ($employees as $user) {
    echo "  - {$user['email']} (Rôle: {$user['role']}) - ID: {$user['id']}\n";
}
echo "\n";

// 3. Chercher l'utilisateur employee@monmiammiam.com
$targetUser = null;
foreach ($employees as $user) {
    if ($user['email'] === 'employee@monmiammiam.com') {
        $targetUser = $user;
        break;
    }
}

if (!$targetUser) {
    echo "❌ Utilisateur employee@monmiammiam.com non trouvé dans la liste des employés\n";
    echo "Création d'un nouvel utilisateur employee...\n";

    // Créer un nouvel utilisateur employee
    $employeeData = [
        'name' => 'Employé Principal',
        'email' => 'employee@monmiammiam.com',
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
            $targetUser = $createData['employee'];
        } else {
            echo "❌ Erreur création employé: " . ($createData['message'] ?? 'Inconnue') . "\n";
        }
    } else {
        echo "❌ Erreur réseau création employé\n";
    }
} else {
    echo "✅ Utilisateur trouvé: {$targetUser['email']} (Rôle actuel: {$targetUser['role']})\n";

    if ($targetUser['role'] !== 'employee') {
        echo "⚠️ Rôle incorrect, tentative de correction...\n";

        // Essayer de supprimer et recréer l'utilisateur
        $deleteResponse = file_get_contents($baseUrl . '/admin/employees/' . $targetUser['id'], false, stream_context_create([
            'http' => [
                'method' => 'DELETE',
                'header' => 'Authorization: Bearer ' . $adminToken
            ]
        ]));

        if ($deleteResponse !== false) {
            $deleteData = json_decode($deleteResponse, true);
            if (isset($deleteData['success']) && $deleteData['success']) {
                echo "✅ Utilisateur supprimé, recréation...\n";

                // Recréer avec le bon rôle
                $employeeData = [
                    'name' => $targetUser['name'],
                    'email' => $targetUser['email'],
                    'password' => 'password123',
                    'password_confirmation' => 'password123',
                    'role' => 'employee',
                    'phone' => $targetUser['phone'] ?? '+237123456789'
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
                        echo "✅ Employé recréé avec le bon rôle: {$createData['employee']['role']}\n";
                        $targetUser = $createData['employee'];
                    } else {
                        echo "❌ Erreur recréation: " . ($createData['message'] ?? 'Inconnue') . "\n";
                    }
                } else {
                    echo "❌ Erreur réseau recréation\n";
                }
            } else {
                echo "❌ Erreur suppression: " . ($deleteData['message'] ?? 'Inconnue') . "\n";
            }
        } else {
            echo "❌ Erreur réseau suppression\n";
        }
    } else {
        echo "✅ Rôle déjà correct\n";
    }
}

// 4. Vérifier le gérant manquant
echo "\n3️⃣ Vérification du gérant manquant...\n";
$gerantFound = false;
foreach ($employees as $user) {
    if ($user['email'] === 'gerant.systeme@monmiammiam.com') {
        $gerantFound = true;
        break;
    }
}

if (!$gerantFound) {
    echo "⚠️ Gérant gerant.systeme@monmiammiam.com manquant, recréation...\n";

    $gerantData = [
        'name' => 'Gérant Système Test',
        'email' => 'gerant.systeme@monmiammiam.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'gerant',
        'phone' => '+237222222222'
    ];

    $createResponse = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => 'Authorization: Bearer ' . $adminToken . "\r\n" . 'Content-Type: application/json',
            'content' => json_encode($gerantData)
        ]
    ]));

    if ($createResponse !== false) {
        $createData = json_decode($createResponse, true);
        if (isset($createData['success']) && $createData['success']) {
            echo "✅ Gérant recréé: {$createData['employee']['name']} ({$createData['employee']['role']})\n";
        } else {
            echo "❌ Erreur recréation gérant: " . ($createData['message'] ?? 'Inconnue') . "\n";
        }
    } else {
        echo "❌ Erreur réseau recréation gérant\n";
    }
} else {
    echo "✅ Gérant trouvé\n";
}

// 5. Test final de connexion
echo "\n4️⃣ Test final de connexion...\n";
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
?>
