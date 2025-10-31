<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;
use App\Models\User;
use App\Mail\ResetPasswordMail;

class ForgotPasswordController extends Controller
{
    public function sendResetLinkEmail(Request $request)
    {
        try {
            $request->validate(['email' => 'required|email']);

            $email = $request->input('email');

            // Vérifier que l'utilisateur existe
            $user = User::where('email', $email)->first();
            if (! $user) {
                // Ne pas révéler que l'utilisateur n'existe pas pour des raisons de sécurité
                return response()->json([
                    'success' => true,
                    'message' => 'Si cet email existe dans notre système, un lien de réinitialisation vous a été envoyé.'
                ], 200);
            }

            // Vérifier que l'utilisateur a un rôle valide (étudiant, employé, gérant, admin)
            if (!in_array($user->role, ['student', 'employee', 'gerant', 'admin', 'employé', 'manager'])) {
                Log::warning("Tentative de réinitialisation de mot de passe pour utilisateur sans rôle valide: {$email}, role: {$user->role}");
            }

            // Vérifier que l'email utilisateur dans la DB est bien celui demandé
            $userEmail = $user->email;
            if ($userEmail !== $email) {
                Log::warning("Email mismatch! DB email: {$userEmail}, Requested email: {$email}");
                // Utiliser l'email de la DB au lieu de celui de la requête
                $email = $userEmail;
            }

            // Créer le token de réinitialisation
            try {
                $token = Password::createToken($user);
                Log::info("Token de réinitialisation créé pour: {$email}, User ID: {$user->id}, Token: " . substr($token, 0, 10) . "...");
            } catch (\Exception $e) {
                Log::error("Erreur création token réinitialisation pour {$email}: " . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la création du lien de réinitialisation. Veuillez réessayer.'
                ], 500);
            }

            // Essayer d'envoyer l'email avec notre mailable personnalisé
            try {
                Log::info("Tentative d'envoi email réinitialisation pour: {$email}, User ID: {$user->id}");

                // Vérifier la configuration email avant d'envoyer
                $mailConfig = [
                    'mailer' => config('mail.default'),
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'username_set' => !empty(config('mail.mailers.smtp.username')),
                    'password_set' => !empty(config('mail.mailers.smtp.password')),
                    'from_address' => config('mail.from.address'),
                ];
                Log::info("Configuration email actuelle:", $mailConfig);

                // Vérifier si la configuration email est valide
                if (config('mail.default') === 'smtp' && empty(config('mail.mailers.smtp.username'))) {
                    Log::warning("Configuration SMTP incomplète: MAIL_USERNAME manquant");
                }
                if (config('mail.default') === 'smtp' && empty(config('mail.mailers.smtp.password'))) {
                    Log::warning("Configuration SMTP incomplète: MAIL_PASSWORD manquant");
                }

                // Envoyer l'email avec notre mailable personnalisé
                $result = Mail::to($email)->send(new ResetPasswordMail($token, $email));

                // Vérifier si l'envoi a réellement réussi
                // Note: Mail::send() retourne généralement void, donc on vérifie les exceptions
                // Si aucune exception n'est levée, l'email a été envoyé (ou mis en queue)

                Log::info("Email de réinitialisation envoyé avec succès à: {$email}");

                // Vérifier que le token est bien stocké en base
                try {
                    $passwordReset = DB::table('password_resets')
                        ->where('email', $email)
                        ->first();

                    if ($passwordReset) {
                        Log::info("Token confirmé stocké en base de données pour: {$email}");
                    } else {
                        Log::warning("Token non trouvé en base de données après création pour: {$email}");
                    }
                } catch (\Exception $e) {
                    Log::warning("Impossible de vérifier le token en base: " . $e->getMessage());
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Un lien de réinitialisation a été envoyé à votre adresse email. Veuillez vérifier votre boîte de réception (et les spams).',
                    'debug' => config('app.debug') ? [
                        'email_sent_to' => $email,
                        'user_id' => $user->id,
                        'user_email_in_db' => $userEmail
                    ] : null
                ], 200);

            } catch (\Illuminate\Http\Exceptions\ThrottleRequestsException $e) {
                // Gérer spécifiquement le rate limiting exception
                Log::warning("Rate limiting pour réinitialisation mot de passe: {$email}");
                return response()->json([
                    'success' => false,
                    'message' => 'Trop de tentatives. Veuillez patienter quelques minutes avant de réessayer.',
                    'throttled' => true
                ], 429);
            } catch (\Exception $e) {
                // Log détaillé de l'erreur
                $errorClass = get_class($e);
                Log::error("Erreur envoi email réinitialisation pour {$email}");
                Log::error("Type d'erreur: {$errorClass}");
                Log::error("Message: " . $e->getMessage());
                Log::error("Fichier: " . $e->getFile() . ":" . $e->getLine());

                // Vérifier si c'est une erreur SMTP
                if (strpos($errorClass, 'Swift_Transport') !== false ||
                    strpos($e->getMessage(), 'SMTP') !== false ||
                    strpos($e->getMessage(), 'Connection') !== false ||
                    strpos($e->getMessage(), 'Authentication') !== false) {
                    Log::error("Erreur SMTP détectée. Vérifiez MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD dans .env");
                }

                // Si le mailer n'est pas configuré en développement, retourner le token pour faciliter les tests
                if (app()->environment('local', 'development') &&
                    (config('mail.default') === 'array' || config('mail.default') === 'log')) {
                    Log::info("Mode développement: Token de réinitialisation créé pour {$email}: {$token}");
                    return response()->json([
                        'success' => true,
                        'message' => 'Lien de réinitialisation généré. En mode développement, le token est disponible dans les logs.',
                        'token' => $token, // En développement seulement pour faciliter les tests
                        'email' => $email,
                        'warning' => 'Configuration email requise pour l\'envoi réel. Configurez SMTP dans votre fichier .env pour recevoir l\'email.'
                    ], 200);
                }

                // En production, le token est créé même si l'email échoue
                // Mais on ne révèle pas le token pour des raisons de sécurité
                Log::warning("Email non envoyé mais token créé pour {$email}. Token: " . substr($token, 0, 10) . "...");

                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de l\'envoi de l\'email. Veuillez vérifier votre configuration email ou contacter l\'administrateur.',
                    'error' => config('app.debug') ? $e->getMessage() : null,
                    'help' => config('app.debug') ? 'Consultez storage/logs/laravel.log pour plus de détails.' : null
                ], 500);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Email invalide',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error("Erreur demande réinitialisation mot de passe: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la demande de réinitialisation'
            ], 500);
        }
    }
}
