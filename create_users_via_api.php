<?php
echo "👥 Création des utilisateurs via API Laravel\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';

// Comptes à créer
$usersToCreate = [
    [
        'name' => 'Étudiant Test',
        'email' => 'student@monmiammiam.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'student'
    ],
    [
        'name' => 'Employé Test',
        'email' => 'employee@monmiammiam.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'employee'
    ]
];

foreach ($usersToCreate as $userData) {
    echo "Création: {$userData['email']} ({$userData['role']})\n";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . '/register');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($userData));

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200 || $httpCode === 201) {
        $data = json_decode($response, true);
        echo "  ✅ Créé avec succès\n";
        if (isset($data['user'])) {
            echo "  Nom: {$data['user']['name']}\n";
            echo "  Rôle: {$data['user']['role']}\n";
        }
    } else {
        $data = json_decode($response, true);
        echo "  ❌ Erreur: " . ($data['message'] ?? "Code $httpCode") . "\n";
    }
    echo "\n";
}

// Tester la connexion de tous les comptes
echo "🔍 Test de connexion de tous les comptes...\n";
$testAccounts = [
    'admin@monmiammiam.com' => 'password123',
    'gerant@monmiammiam.com' => 'password123',
    'student@monmiammiam.com' => 'password123',
    'employee@monmiammiam.com' => 'password123'
];

foreach ($testAccounts as $email => $password) {
    echo "Test: $email\n";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . '/login');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'email' => $email,
        'password' => $password
    ]));

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        echo "  ✅ Connexion OK - Rôle: {$data['user']['role']}\n";
    } else {
        echo "  ❌ Échec connexion\n";
    }
}

echo "\n✅ Test terminé\n";
?>
