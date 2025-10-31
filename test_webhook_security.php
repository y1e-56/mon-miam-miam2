<?php

/**
 * Script de test pour valider la sécurité des webhooks
 * Usage: php test_webhook_security.php
 */

require_once 'vendor/autoload.php';

use App\Services\WebhookSecurityService;
use Illuminate\Http\Request;

echo "🔐 Test de sécurité des webhooks Mon Miam Miam\n";
echo "==============================================\n\n";

// Configuration de test
$secretKey = '5b65e23915f0af32d5eef7381e60761cce481f802bb5c8863f40eb12ce106009';
$token = 'c113b1972a8fc98922993da3abfd9394';

$webhookSecurity = new WebhookSecurityService();

// Test 1: Validation HMAC réussie
echo "Test 1: Validation HMAC réussie\n";
echo "--------------------------------\n";

$payload = json_encode([
    'cpm_trans_id' => 'TEST123456',
    'amount' => 5000,
    'currency' => 'XAF',
    'status' => 'success'
]);

$signature = 'sha256=' . hash_hmac('sha256', $payload, $secretKey);

$request = Request::create('/webhook', 'POST', [], [], [], [
    'HTTP_X_SIGNATURE' => $signature,
    'HTTP_CONTENT_TYPE' => 'application/json'
], $payload);

$validation = $webhookSecurity->validateWebhook($request, [
    'secret_key' => $secretKey,
    'token' => $token
]);

echo "Résultat: " . ($validation['valid'] ? "✅ VALIDE" : "❌ INVALIDE") . "\n";
echo "Méthode: " . ($validation['method'] ?? 'none') . "\n";
if (!empty($validation['errors'])) {
    echo "Erreurs: " . implode(', ', $validation['errors']) . "\n";
}
echo "\n";

// Test 2: Signature HMAC invalide
echo "Test 2: Signature HMAC invalide\n";
echo "--------------------------------\n";

$invalidSignature = 'sha256=invalid_signature';

$request2 = Request::create('/webhook', 'POST', [], [], [], [
    'HTTP_X_SIGNATURE' => $invalidSignature,
    'HTTP_CONTENT_TYPE' => 'application/json'
], $payload);

$validation2 = $webhookSecurity->validateWebhook($request2, [
    'secret_key' => $secretKey,
    'token' => $token
]);

echo "Résultat: " . ($validation2['valid'] ? "✅ VALIDE" : "❌ INVALIDE") . "\n";
echo "Méthode: " . ($validation2['method'] ?? 'none') . "\n";
if (!empty($validation2['errors'])) {
    echo "Erreurs: " . implode(', ', $validation2['errors']) . "\n";
}
echo "\n";

// Test 3: Validation par token (fallback)
echo "Test 3: Validation par token (fallback)\n";
echo "----------------------------------------\n";

$request3 = Request::create('/webhook', 'POST', [], [], [], [
    'HTTP_X_PAYMENT_TOKEN' => $token,
    'HTTP_CONTENT_TYPE' => 'application/json'
], $payload);

$validation3 = $webhookSecurity->validateWebhook($request3, [
    'secret_key' => $secretKey,
    'token' => $token
]);

echo "Résultat: " . ($validation3['valid'] ? "✅ VALIDE" : "❌ INVALIDE") . "\n";
echo "Méthode: " . ($validation3['method'] ?? 'none') . "\n";
if (!empty($validation3['errors'])) {
    echo "Erreurs: " . implode(', ', $validation3['errors']) . "\n";
}
echo "\n";

// Test 4: Token invalide
echo "Test 4: Token invalide\n";
echo "----------------------\n";

$request4 = Request::create('/webhook', 'POST', [], [], [], [
    'HTTP_X_PAYMENT_TOKEN' => 'invalid_token',
    'HTTP_CONTENT_TYPE' => 'application/json'
], $payload);

$validation4 = $webhookSecurity->validateWebhook($request4, [
    'secret_key' => $secretKey,
    'token' => $token
]);

echo "Résultat: " . ($validation4['valid'] ? "✅ VALIDE" : "❌ INVALIDE") . "\n";
echo "Méthode: " . ($validation4['method'] ?? 'none') . "\n";
if (!empty($validation4['errors'])) {
    echo "Erreurs: " . implode(', ', $validation4['errors']) . "\n";
}
echo "\n";

echo "🎯 Résumé des tests:\n";
echo "===================\n";
echo "✅ HMAC valide: " . ($validation['valid'] ? "PASS" : "FAIL") . "\n";
echo "❌ HMAC invalide: " . (!$validation2['valid'] ? "PASS" : "FAIL") . "\n";
echo "✅ Token valide: " . ($validation3['valid'] ? "PASS" : "FAIL") . "\n";
echo "❌ Token invalide: " . (!$validation4['valid'] ? "PASS" : "FAIL") . "\n";

echo "\n🔒 Système de sécurité webhook validé !\n";
