<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class CookieConsentController extends Controller
{
    /**
     * Enregistrer le consentement aux cookies
     */
    public function storeConsent(Request $request)
    {
        $request->validate([
            'necessary' => 'required|boolean',
            'analytics' => 'boolean',
            'marketing' => 'boolean',
            'preferences' => 'boolean'
        ]);

        $consent = [
            'necessary' => $request->necessary,
            'analytics' => $request->analytics ?? false,
            'marketing' => $request->marketing ?? false,
            'preferences' => $request->preferences ?? false,
            'timestamp' => now()->toISOString(),
            'version' => '1.0'
        ];

        // Enregistrer le consentement dans un cookie sécurisé
        $cookie = Cookie::make(
            'cookie_consent',
            json_encode($consent),
            60 * 24 * 365, // 1 an
            '/',
            null,
            true,  // HTTPS seulement
            true,  // HttpOnly
            false, // Raw
            'strict' // SameSite
        );

        // Log du consentement pour audit RGPD
        \Log::info('Consentement cookies enregistré', [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'consent' => $consent
        ]);

        return response()->json([
            'message' => 'Consentement enregistré avec succès',
            'consent' => $consent
        ])->withCookie($cookie);
    }

    /**
     * Récupérer le consentement actuel
     */
    public function getConsent(Request $request)
    {
        $consentCookie = $request->cookie('cookie_consent');
        
        if ($consentCookie) {
            $consent = json_decode($consentCookie, true);
        } else {
            $consent = [
                'necessary' => true, // Toujours true par défaut
                'analytics' => false,
                'marketing' => false,
                'preferences' => false,
                'timestamp' => null,
                'version' => '1.0'
            ];
        }

        return response()->json([
            'consent' => $consent,
            'has_consent' => !is_null($consent['timestamp'])
        ]);
    }

    /**
     * Mettre à jour le consentement
     */
    public function updateConsent(Request $request)
    {
        $request->validate([
            'analytics' => 'boolean',
            'marketing' => 'boolean',
            'preferences' => 'boolean'
        ]);

        $currentConsent = json_decode($request->cookie('cookie_consent', '{}'), true);
        
        $consent = [
            'necessary' => true, // Toujours true
            'analytics' => $request->analytics ?? $currentConsent['analytics'] ?? false,
            'marketing' => $request->marketing ?? $currentConsent['marketing'] ?? false,
            'preferences' => $request->preferences ?? $currentConsent['preferences'] ?? false,
            'timestamp' => now()->toISOString(),
            'version' => '1.0'
        ];

        $cookie = Cookie::make(
            'cookie_consent',
            json_encode($consent),
            60 * 24 * 365,
            '/',
            null,
            true,
            true,
            false,
            'strict'
        );

        \Log::info('Consentement cookies mis à jour', [
            'ip' => $request->ip(),
            'consent' => $consent
        ]);

        return response()->json([
            'message' => 'Consentement mis à jour',
            'consent' => $consent
        ])->withCookie($cookie);
    }

    /**
     * Révoquer le consentement
     */
    public function revokeConsent(Request $request)
    {
        // Supprimer le cookie de consentement
        $cookie = Cookie::forget('cookie_consent');

        \Log::info('Consentement cookies révoqué', [
            'ip' => $request->ip()
        ]);

        return response()->json([
            'message' => 'Consentement révoqué'
        ])->withCookie($cookie);
    }

    /**
     * Obtenir les statistiques de consentement (admin)
     */
    public function getConsentStats(Request $request)
    {
        // Dans un vrai système, vous analyseriez les logs ou une table dédiée
        $stats = [
            'total_consents' => 0,
            'consent_rate' => 0,
            'by_category' => [
                'necessary' => 0,
                'analytics' => 0,
                'marketing' => 0,
                'preferences' => 0
            ],
            'last_30_days' => 0
        ];

        return response()->json($stats);
    }

    /**
     * Obtenir les informations sur les cookies utilisés
     */
    public function getCookieInfo()
    {
        $cookieInfo = [
            'necessary' => [
                'name' => 'Cookies nécessaires',
                'description' => 'Ces cookies sont essentiels au fonctionnement du site web et ne peuvent pas être désactivés.',
                'cookies' => [
                    'session' => 'Maintient la session utilisateur',
                    'csrf_token' => 'Protection contre les attaques CSRF',
                    'cookie_consent' => 'Mémorise vos préférences de cookies'
                ]
            ],
            'analytics' => [
                'name' => 'Cookies d\'analyse',
                'description' => 'Ces cookies nous aident à comprendre comment les visiteurs interagissent avec notre site web.',
                'cookies' => [
                    'analytics_session' => 'Suivi des sessions utilisateur',
                    'page_views' => 'Comptage des pages vues'
                ]
            ],
            'marketing' => [
                'name' => 'Cookies marketing',
                'description' => 'Ces cookies sont utilisés pour diffuser des publicités plus pertinentes.',
                'cookies' => [
                    'ad_preferences' => 'Préférences publicitaires',
                    'tracking_pixel' => 'Suivi des conversions'
                ]
            ],
            'preferences' => [
                'name' => 'Cookies de préférences',
                'description' => 'Ces cookies mémorisent vos préférences et paramètres.',
                'cookies' => [
                    'language' => 'Langue préférée',
                    'theme' => 'Thème de l\'interface',
                    'notifications' => 'Préférences de notifications'
                ]
            ]
        ];

        return response()->json($cookieInfo);
    }
}
