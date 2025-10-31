<?php

echo "🧪 Test de l'API d'inscription avec code de parrainage...\n\n";

// Test 1: Inscription sans code de parrainage
echo "1️⃣ Test inscription SANS code de parrainage :\n";
$data1 = [
    'name' => 'Test Sans Code',
    'email' => 'sans.code.' . time() . '@test.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'phone' => '+237 690 000 000'
];

$response1 = testRegistration($data1);
echo "Résultat : " . ($response1['success'] ? '✅ Succès' : '❌ Échec') . "\n";
if ($response1['success']) {
    echo "Points reçus : " . $response1['user']['loyalty_points'] . "\n";
}
echo "\n";

// Test 2: Inscription avec code de parrainage valide
echo "2️⃣ Test inscription AVEC code de parrainage valide :\n";
$data2 = [
    'name' => 'Test Avec Code',
    'email' => 'avec.code.' . time() . '@test.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'phone' => '+237 690 000 000',
    'referral_code' => 'QMZE7H6Z' // Code valide d'un utilisateur existant
];

$response2 = testRegistration($data2);
echo "Résultat : " . ($response2['success'] ? '✅ Succès' : '❌ Échec') . "\n";
if ($response2['success']) {
    echo "Points reçus : " . $response2['user']['loyalty_points'] . "\n";
} else {
    echo "Erreur : " . $response2['error'] . "\n";
}
echo "\n";

// Test 3: Inscription avec code de parrainage invalide
echo "3️⃣ Test inscription AVEC code de parrainage invalide :\n";
$data3 = [
    'name' => 'Test Code Invalide',
    'email' => 'code.invalide.' . time() . '@test.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'phone' => '+237 690 000 000',
    'referral_code' => 'CODEINVALIDE'
];

$response3 = testRegistration($data3);
echo "Résultat : " . ($response3['success'] ? '✅ Succès' : '❌ Échec') . "\n";
if ($response3['success']) {
    echo "Points reçus : " . $response3['user']['loyalty_points'] . "\n";
} else {
    echo "Erreur : " . $response3['error'] . "\n";
}

function testRegistration($data) {
    $url = 'http://localhost:8000/api/register';

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $result = json_decode($response, true);

    if ($httpCode === 201) {
        return ['success' => true, 'user' => $result['user']];
    } else {
        return ['success' => false, 'error' => $result['message'] ?? 'Erreur inconnue'];
    }
}

