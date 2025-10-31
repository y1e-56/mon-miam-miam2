<?php
echo "🔍 Test Direct Connexion Frontend\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';

// Test avec les comptes mis à jour
$testAccounts = [
    'admin@monmiammiam.com' => 'password123',
    'gerant@monmiammiam.com' => 'password123',
    'student@monmiammiam.com' => 'password123',
    'employee@monmiammiam.com' => 'password123'
];

foreach ($testAccounts as $email => $password) {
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
            echo "  Utilisateur: " . ($data['user']['name'] ?? 'N/A') . "\n";
            echo "  Rôle: " . ($data['user']['role'] ?? 'N/A') . "\n";
        } else {
            echo "  ❌ Échec connexion\n";
            echo "  Message: " . ($data['message'] ?? 'Aucun message') . "\n";
        }
    }
    echo "\n";
}

echo "✅ Test terminé\n";
?>
