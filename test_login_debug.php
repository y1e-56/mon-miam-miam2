<?php
echo "🔍 Debug Connexion API\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';

// Test avec différents formats
$testCredentials = [
    'admin@monmiammiam.com' => 'password123',
    'gerant@monmiammiam.com' => 'password123',
    'student@monmiammiam.com' => 'password123'
];

foreach ($testCredentials as $email => $password) {
    echo "Test connexion: $email\n";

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
    $error = curl_error($ch);
    curl_close($ch);

    echo "  Code HTTP: $httpCode\n";
    if ($error) {
        echo "  Erreur cURL: $error\n";
    } else {
        $data = json_decode($response, true);
        if ($httpCode === 200) {
            echo "  ✅ Connexion réussie\n";
            echo "  Token: " . substr($data['token'] ?? 'N/A', 0, 20) . "...\n";
        } else {
            echo "  ❌ Échec connexion\n";
            echo "  Message: " . ($data['message'] ?? 'Aucun message') . "\n";
        }
    }
    echo "\n";
}

// Vérifier les utilisateurs en base
echo "🔍 Vérification utilisateurs en base...\n";
try {
    $pdo = new PDO('pgsql:host=localhost;port=5432;dbname=monmiammiam', 'postgres', 'password');
    $stmt = $pdo->query("SELECT email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Utilisateurs récents:\n";
    foreach ($users as $user) {
        echo "  - {$user['email']} ({$user['role']}) - {$user['created_at']}\n";
    }
} catch (Exception $e) {
    echo "Erreur base de données: " . $e->getMessage() . "\n";
}

echo "\n✅ Debug terminé\n";
?>
