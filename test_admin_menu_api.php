<?php
echo "🔍 Test API Menu Admin\n\n";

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

$adminData = json_decode($adminResponse, true);
$adminToken = $adminData['token'];
echo "✅ Admin connecté\n\n";

// 2. Test API menu avec détails
echo "2️⃣ Test API menu avec détails...\n";
$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'Authorization: Bearer ' . $adminToken . "\r\n" . 'Accept: application/json'
    ]
]);

$menuResponse = file_get_contents($baseUrl . '/admin/menu', false, $context);

echo "Code de réponse HTTP: " . $http_response_header[0] . "\n";
echo "Réponse brute: " . $menuResponse . "\n\n";

if ($menuResponse !== false) {
    $menuData = json_decode($menuResponse, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "✅ JSON valide\n";
        echo "Contenu: " . json_encode($menuData, JSON_PRETTY_PRINT) . "\n";
    } else {
        echo "❌ JSON invalide: " . json_last_error_msg() . "\n";
    }
} else {
    echo "❌ Erreur réseau\n";
}

// 3. Test avec curl si disponible
echo "\n3️⃣ Test avec curl...\n";
$curlCommand = "curl -H \"Authorization: Bearer $adminToken\" -H \"Accept: application/json\" \"$baseUrl/admin/menu\"";
echo "Commande: $curlCommand\n";
$curlOutput = shell_exec($curlCommand);
echo "Résultat curl: $curlOutput\n";
?>
