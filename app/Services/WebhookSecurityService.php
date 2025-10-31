<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookSecurityService
{
    /**
     * Valide la signature HMAC du webhook
     */
    public function validateHmacSignature(Request $request, string $secretKey): bool
    {
        $signature = $request->header('X-Signature') ?? $request->header('X-CinetPay-Signature');

        if (!$signature) {
            Log::warning('Webhook: Signature manquante', [
                'ip' => $request->ip(),
                'headers' => $request->headers->all()
            ]);
            return false;
        }

        // Récupérer le payload brut
        $payload = $request->getContent();

        // Calculer la signature attendue
        $expectedSignature = 'sha256=' . hash_hmac('sha256', $payload, $secretKey);

        // Comparaison sécurisée des signatures
        if (!hash_equals($expectedSignature, $signature)) {
            Log::warning('Webhook: Signature invalide', [
                'ip' => $request->ip(),
                'expected' => $expectedSignature,
                'received' => $signature,
                'payload' => $payload
            ]);
            return false;
        }

        return true;
    }

    /**
     * Valide le token simple (fallback)
     */
    public function validateToken(Request $request, string $token): bool
    {
        $receivedToken = $request->header('X-Payment-Token') ?? $request->header('Authorization');

        if (!$receivedToken) {
            return false;
        }

        // Nettoyer le token (enlever "Bearer " si présent)
        $receivedToken = str_replace('Bearer ', '', $receivedToken);

        return hash_equals($token, $receivedToken);
    }

    /**
     * Valide l'IP du webhook (whitelist)
     */
    public function validateIp(Request $request, array $allowedIps = []): bool
    {
        $clientIp = $request->ip();

        // IPs autorisées par défaut (CinetPay)
        $defaultAllowedIps = [
            '41.79.44.1',
            '41.79.44.2',
            '41.79.44.3',
            '41.79.44.4',
            '41.79.44.5',
            '127.0.0.1', // Pour les tests locaux
            '::1'        // IPv6 local
        ];

        $allowedIps = array_merge($defaultAllowedIps, $allowedIps);

        return in_array($clientIp, $allowedIps);
    }

    /**
     * Valide le timestamp pour éviter les attaques de replay
     */
    public function validateTimestamp(Request $request, int $maxAgeSeconds = 300): bool
    {
        $timestamp = $request->header('X-Timestamp') ?? $request->input('timestamp');

        if (!$timestamp) {
            return true; // Pas de timestamp = pas de validation
        }

        $currentTime = time();
        $requestTime = (int) $timestamp;

        if (abs($currentTime - $requestTime) > $maxAgeSeconds) {
            Log::warning('Webhook: Timestamp trop ancien', [
                'current' => $currentTime,
                'request' => $requestTime,
                'diff' => abs($currentTime - $requestTime)
            ]);
            return false;
        }

        return true;
    }

    /**
     * Validation complète du webhook
     */
    public function validateWebhook(Request $request, array $options = []): array
    {
        $secretKey = $options['secret_key'] ?? config('services.payment.webhook_secret') ?? env('PAYMENT_WEBHOOK_SECRET');
        $token = $options['token'] ?? config('services.payment.webhook_token') ?? env('PAYMENT_WEBHOOK_TOKEN', 'test_webhook_token');
        $allowedIps = $options['allowed_ips'] ?? [];
        $maxAgeSeconds = $options['max_age_seconds'] ?? 300;

        $validation = [
            'valid' => true,
            'errors' => [],
            'method' => null
        ];

        // Essayer d'abord la validation HMAC
        if ($secretKey && $this->validateHmacSignature($request, $secretKey)) {
            $validation['method'] = 'hmac';
            return $validation;
        }

        // Fallback sur la validation par token
        if ($token && $this->validateToken($request, $token)) {
            $validation['method'] = 'token';

            // Validation IP supplémentaire pour les tokens
            if (!$this->validateIp($request, $allowedIps)) {
                $validation['valid'] = false;
                $validation['errors'][] = 'IP non autorisée';
            }

            // Validation timestamp
            if (!$this->validateTimestamp($request, $maxAgeSeconds)) {
                $validation['valid'] = false;
                $validation['errors'][] = 'Timestamp invalide';
            }

            return $validation;
        }

        // Aucune validation réussie
        $validation['valid'] = false;
        $validation['errors'][] = 'Signature ou token invalide';

        return $validation;
    }

    /**
     * Log sécurisé des tentatives de webhook
     */
    public function logWebhookAttempt(Request $request, bool $valid, array $validation = []): void
    {
        $logData = [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'valid' => $valid,
            'method' => $validation['method'] ?? 'none',
            'errors' => $validation['errors'] ?? [],
            'timestamp' => now()->toISOString()
        ];

        if ($valid) {
            Log::info('Webhook validé avec succès', $logData);
        } else {
            Log::warning('Tentative de webhook invalide', $logData);
        }
    }
}
