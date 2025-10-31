<?php
echo "=== Test de connexion du gérant ===\n\n";

// Test de connexion avec l'API
$loginData = [
    'email' => 'gerant@monmiammiam.com',
    'password' => 'password123'
];

$url = 'http://localhost:8000/api/login';
$options = [
    'http' => [
        'header' => "Content-type: application/json\r\n",
        'method' => 'POST',
        'content' => json_encode($loginData)
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

if ($result === FALSE) {
    echo "❌ Erreur de connexion à l'API\n";
    echo "Vérifiez que le serveur Laravel est démarré sur le port 8000\n";
} else {
    $response = json_decode($result, true);

    echo "=== Réponse de l'API ===\n";
    echo "Status: " . ($response['success'] ? 'Succès' : 'Échec') . "\n";

    if (isset($response['user'])) {
        echo "Utilisateur: " . $response['user']['name'] . "\n";
        echo "Email: " . $response['user']['email'] . "\n";
        echo "Rôle: " . $response['user']['role'] . "\n";

        if ($response['user']['role'] === 'manager') {
            echo "✅ Rôle correct (manager)\n";
            echo "✅ Redirection vers: gerant-dashboard\n";
        } else {
            echo "❌ Rôle incorrect: " . $response['user']['role'] . "\n";
            echo "❌ Attendu: manager\n";
        }
    } else {
        echo "❌ Pas d'utilisateur dans la réponse\n";
    }

    if (isset($response['token'])) {
        echo "Token: " . substr($response['token'], 0, 20) . "...\n";
    }

    echo "\n=== Données complètes ===\n";
    print_r($response);
}

echo "\n=== Test de l'API de connexion ===\n";
echo "URL: $url\n";
echo "Données: " . json_encode($loginData) . "\n";
?>
