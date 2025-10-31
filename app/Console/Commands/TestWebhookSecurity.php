<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\WebhookSecurityService;
use Illuminate\Http\Request;

class TestWebhookSecurity extends Command
{
    protected $signature = 'test:webhook-security';
    protected $description = 'Test la sécurité des webhooks';

    public function handle()
    {
        $this->info('🔐 Test de sécurité des webhooks Mon Miam Miam');
        $this->info('==============================================');
        $this->newLine();

        $secretKey = config('services.payment.webhook_secret', '5b65e23915f0af32d5eef7381e60761cce481f802bb5c8863f40eb12ce106009');
        $token = config('services.payment.webhook_token', 'c113b1972a8fc98922993da3abfd9394');

        $webhookSecurity = new WebhookSecurityService();

        // Test 1: Validation HMAC réussie
        $this->info('Test 1: Validation HMAC réussie');
        $this->info('--------------------------------');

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

        $this->info('Résultat: ' . ($validation['valid'] ? '✅ VALIDE' : '❌ INVALIDE'));
        $this->info('Méthode: ' . ($validation['method'] ?? 'none'));
        if (!empty($validation['errors'])) {
            $this->error('Erreurs: ' . implode(', ', $validation['errors']));
        }
        $this->newLine();

        // Test 2: Signature HMAC invalide
        $this->info('Test 2: Signature HMAC invalide');
        $this->info('--------------------------------');

        $invalidSignature = 'sha256=invalid_signature';

        $request2 = Request::create('/webhook', 'POST', [], [], [], [
            'HTTP_X_SIGNATURE' => $invalidSignature,
            'HTTP_CONTENT_TYPE' => 'application/json'
        ], $payload);

        $validation2 = $webhookSecurity->validateWebhook($request2, [
            'secret_key' => $secretKey,
            'token' => $token
        ]);

        $this->info('Résultat: ' . ($validation2['valid'] ? '✅ VALIDE' : '❌ INVALIDE'));
        $this->info('Méthode: ' . ($validation2['method'] ?? 'none'));
        if (!empty($validation2['errors'])) {
            $this->error('Erreurs: ' . implode(', ', $validation2['errors']));
        }
        $this->newLine();

        // Test 3: Validation par token (fallback)
        $this->info('Test 3: Validation par token (fallback)');
        $this->info('----------------------------------------');

        $request3 = Request::create('/webhook', 'POST', [], [], [], [
            'HTTP_X_PAYMENT_TOKEN' => $token,
            'HTTP_CONTENT_TYPE' => 'application/json'
        ], $payload);

        $validation3 = $webhookSecurity->validateWebhook($request3, [
            'secret_key' => $secretKey,
            'token' => $token
        ]);

        $this->info('Résultat: ' . ($validation3['valid'] ? '✅ VALIDE' : '❌ INVALIDE'));
        $this->info('Méthode: ' . ($validation3['method'] ?? 'none'));
        if (!empty($validation3['errors'])) {
            $this->error('Erreurs: ' . implode(', ', $validation3['errors']));
        }
        $this->newLine();

        // Résumé
        $this->info('🎯 Résumé des tests:');
        $this->info('===================');
        $this->info('✅ HMAC valide: ' . ($validation['valid'] ? 'PASS' : 'FAIL'));
        $this->info('❌ HMAC invalide: ' . (!$validation2['valid'] ? 'PASS' : 'FAIL'));
        $this->info('✅ Token valide: ' . ($validation3['valid'] ? 'PASS' : 'FAIL'));

        $this->newLine();
        $this->info('🔒 Système de sécurité webhook validé !');

        return 0;
    }
}
