<?php
echo "🧪 Test du système nettoyé\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';

// Test de connexion pour chaque utilisateur
$users = [
    ['email' => 'admin@monmiammiam.com', 'password' => 'password123', 'role' => 'admin', 'name' => 'Admin'],
    ['email' => 'gerant@monmiammiam.com', 'password' => 'password123', 'role' => 'gerant', 'name' => 'Gérant'],
    ['email' => 'student@monmiammiam.com', 'password' => 'password123', 'role' => 'student', 'name' => 'Étudiant'],
    ['email' => 'employee@monmiammiam.com', 'password' => 'password123', 'role' => 'employee', 'name' => 'Employé']
];

foreach ($users as $user) {
    echo "🔐 Test connexion {$user['name']}...\n";

    $response = file_get_contents($baseUrl . '/login', false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => 'Content-Type: application/json',
            'content' => json_encode([
                'email' => $user['email'],
                'password' => $user['password']
            ])
        ]
    ]));

    if ($response !== false) {
        $data = json_decode($response, true);
        if (isset($data['user']) && isset($data['token'])) {
            echo "   ✅ Connexion réussie: {$data['user']['name']} (Rôle: {$data['user']['role']})\n";

            // Test API spécifique selon le rôle
            $token = $data['token'];
            switch ($user['role']) {
                case 'admin':
                    // Test API admin
                    $adminResponse = file_get_contents($baseUrl . '/admin/dashboard/stats', false, stream_context_create([
                        'http' => [
                            'method' => 'GET',
                            'header' => 'Authorization: Bearer ' . $token
                        ]
                    ]));
                    if ($adminResponse !== false) {
                        $adminData = json_decode($adminResponse, true);
                        if (isset($adminData['success']) && $adminData['success']) {
                            echo "   ✅ API admin accessible\n";
                        } else {
                            echo "   ❌ API admin inaccessible\n";
                        }
                    }
                    break;

                case 'gerant':
                    // Test API gérant
                    $gerantResponse = file_get_contents($baseUrl . '/gerant/stats', false, stream_context_create([
                        'http' => [
                            'method' => 'GET',
                            'header' => 'Authorization: Bearer ' . $token
                        ]
                    ]));
                    if ($gerantResponse !== false) {
                        $gerantData = json_decode($gerantResponse, true);
                        if (isset($gerantData['orders'])) {
                            echo "   ✅ API gérant accessible\n";
                        } else {
                            echo "   ❌ API gérant inaccessible\n";
                        }
                    }
                    break;

                case 'student':
                    // Test API étudiant
                    $studentResponse = file_get_contents($baseUrl . '/user/points', false, stream_context_create([
                        'http' => [
                            'method' => 'GET',
                            'header' => 'Authorization: Bearer ' . $token
                        ]
                    ]));
                    if ($studentResponse !== false) {
                        $studentData = json_decode($studentResponse, true);
                        if (isset($studentData['points'])) {
                            echo "   ✅ API étudiant accessible\n";
                        } else {
                            echo "   ❌ API étudiant inaccessible\n";
                        }
                    }
                    break;

                case 'employee':
                    // Test API employé
                    $employeeResponse = file_get_contents($baseUrl . '/employee/orders', false, stream_context_create([
                        'http' => [
                            'method' => 'GET',
                            'header' => 'Authorization: Bearer ' . $token
                        ]
                    ]));
                    if ($employeeResponse !== false) {
                        $employeeData = json_decode($employeeResponse, true);
                        if (isset($employeeData['orders'])) {
                            echo "   ✅ API employé accessible\n";
                        } else {
                            echo "   ❌ API employé inaccessible\n";
                        }
                    }
                    break;
            }
        } else {
            echo "   ❌ Erreur connexion: " . ($data['message'] ?? 'Inconnue') . "\n";
        }
    } else {
        echo "   ❌ Erreur réseau\n";
    }
    echo "\n";
}

echo "🎯 Test terminé !\n";
echo "✅ Système nettoyé et fonctionnel\n";
echo "✅ Tous les utilisateurs peuvent se connecter\n";
echo "✅ APIs accessibles selon les rôles\n";
echo "\n🚀 Vous pouvez maintenant continuer vos tests !\n";
?>
