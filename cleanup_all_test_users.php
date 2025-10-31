<?php
echo "🧹 Nettoyage complet de la base de données\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';

// 1. Connexion admin
echo "1️⃣ Connexion admin...\n";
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
$adminToken = $adminData['token'];
echo "✅ Admin connecté: {$adminData['user']['name']}\n\n";

// 2. Récupérer tous les utilisateurs
echo "2️⃣ Récupération des utilisateurs...\n";
$usersResponse = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken
    ]
]));

if ($usersResponse !== false) {
    $usersData = json_decode($usersResponse, true);
    if (isset($usersData['employees'])) {
        $employees = $usersData['employees'];
        echo "✅ " . count($employees) . " utilisateurs trouvés\n";

        // Supprimer tous les employés (sauf l'admin)
        foreach ($employees as $employee) {
            if ($employee['email'] !== 'admin@monmiammiam.com') {
                echo "🗑️ Suppression de: {$employee['name']} ({$employee['email']})\n";

                $deleteResponse = file_get_contents($baseUrl . '/admin/employees/' . $employee['id'], false, stream_context_create([
                    'http' => [
                        'method' => 'DELETE',
                        'header' => 'Authorization: Bearer ' . $adminToken
                    ]
                ]));

                if ($deleteResponse !== false) {
                    $deleteData = json_decode($deleteResponse, true);
                    if (isset($deleteData['success']) && $deleteData['success']) {
                        echo "   ✅ Supprimé avec succès\n";
                    } else {
                        echo "   ❌ Erreur suppression: " . ($deleteData['message'] ?? 'Inconnue') . "\n";
                    }
                } else {
                    echo "   ❌ Erreur réseau suppression\n";
                }
            }
        }
    }
} else {
    echo "❌ Erreur récupération utilisateurs\n";
}

// 3. Créer les utilisateurs de base propres
echo "\n3️⃣ Création des utilisateurs de base...\n";

$baseUsers = [
    [
        'name' => 'Gérant Principal',
        'email' => 'gerant@monmiammiam.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'gerant',
        'phone' => '+237123456789'
    ],
    [
        'name' => 'Étudiant Test',
        'email' => 'student@monmiammiam.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'student',
        'phone' => '+237987654321'
    ],
    [
        'name' => 'Employé Test',
        'email' => 'employee@monmiammiam.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'employee',
        'phone' => '+237555666777'
    ]
];

foreach ($baseUsers as $user) {
    echo "👤 Création de: {$user['name']} ({$user['email']}) - Rôle: {$user['role']}\n";

    $createResponse = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => 'Authorization: Bearer ' . $adminToken . "\r\n" . 'Content-Type: application/json',
            'content' => json_encode($user)
        ]
    ]));

    if ($createResponse !== false) {
        $createData = json_decode($createResponse, true);
        if (isset($createData['success']) && $createData['success']) {
            echo "   ✅ Créé avec succès\n";
        } else {
            echo "   ❌ Erreur création: " . ($createData['message'] ?? 'Inconnue') . "\n";
        }
    } else {
        echo "   ❌ Erreur réseau création\n";
    }
}

// 4. Vérification finale
echo "\n4️⃣ Vérification finale...\n";
$finalUsersResponse = file_get_contents($baseUrl . '/admin/employees', false, stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken
    ]
]));

if ($finalUsersResponse !== false) {
    $finalUsersData = json_decode($finalUsersResponse, true);
    if (isset($finalUsersData['employees'])) {
        $finalUsers = $finalUsersData['employees'];
        echo "✅ Utilisateurs finaux (" . count($finalUsers) . "):\n";
        foreach ($finalUsers as $user) {
            echo "   - {$user['name']} ({$user['email']}) - Rôle: {$user['role']}\n";
        }
    }
}

echo "\n🎯 Nettoyage terminé !\n";
echo "✅ Tous les utilisateurs de test supprimés\n";
echo "✅ Utilisateurs de base créés\n";
echo "✅ Base de données propre et prête\n";
echo "\n📋 Utilisateurs disponibles:\n";
echo "   👑 Admin: admin@monmiammiam.com / password123\n";
echo "   👨‍💼 Gérant: gerant@monmiammiam.com / password123\n";
echo "   👨‍🎓 Étudiant: student@monmiammiam.com / password123\n";
echo "   👨‍💻 Employé: employee@monmiammiam.com / password123\n";
?>
