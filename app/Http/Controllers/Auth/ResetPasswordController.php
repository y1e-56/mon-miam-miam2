<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ResetPasswordController extends Controller
{
    public function reset(Request $request)
    {
        try {
            $request->validate([
                'token' => 'required|string',
                'email' => 'required|email',
                'password' => 'required|confirmed|min:8',
            ]);

            // Vérifier que l'utilisateur existe
            $user = \App\Models\User::where('email', $request->email)->first();
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun utilisateur trouvé avec cet email.'
                ], 404);
            }

            // Réinitialiser le mot de passe
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, $password) {
                    $user->password = Hash::make($password);
                    $user->save();

                    // Optionnel : supprimer tous les tokens existants pour forcer une nouvelle connexion
                    $user->tokens()->delete();
                }
            );

            if ($status == Password::PASSWORD_RESET) {
                return response()->json([
                    'success' => true,
                    'message' => 'Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter.'
                ], 200);
            }

            // Gérer les erreurs spécifiques
            $errorMessages = [
                Password::INVALID_TOKEN => 'Le lien de réinitialisation est invalide ou a expiré.',
                Password::INVALID_USER => 'Aucun utilisateur trouvé avec cet email.',
                Password::THROTTLED => 'Trop de tentatives. Veuillez réessayer plus tard.',
            ];

            $errorMessage = $errorMessages[$status] ?? __($status) ?? 'Erreur lors de la réinitialisation du mot de passe.';

            return response()->json([
                'success' => false,
                'message' => $errorMessage
            ], 400);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error("Erreur réinitialisation mot de passe: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réinitialisation du mot de passe.'
            ], 500);
        }
    }
}
