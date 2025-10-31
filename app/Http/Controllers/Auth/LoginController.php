<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            $user = User::where('email', $request->email)->first();
            if (! $user || ! Hash::check($request->password, $user->password)) {
                return response()->json(['message' => 'Invalid credentials'], 401);
            }

            // Créer le token avec gestion d'erreur
            try {
                $token = $user->createToken('api-token')->plainTextToken;
            } catch (\Exception $e) {
                \Log::error('Erreur création token pour ' . $user->email . ': ' . $e->getMessage());
                return response()->json([
                    'message' => 'Erreur lors de la création du token',
                    'error' => $e->getMessage()
                ], 500);
            }

            // Sérialiser seulement les champs nécessaires pour éviter les erreurs avec les relations
            $userData = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role ?? 'student',
                'loyalty_points' => $user->loyalty_points ?? 0,
                'loyaltyPoints' => $user->loyalty_points ?? 0, // Alias pour compatibilité frontend
                'referral_code' => $user->referral_code ?? null,
                'referralCode' => $user->referral_code ?? null, // Alias pour compatibilité frontend
                'phone' => $user->phone ?? null,
            ];

            return response()->json([
                'success' => true,
                'user' => $userData,
                'token' => $token
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Erreur login: ' . $e->getMessage() . ' - Trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la connexion',
                'error' => config('app.debug') ? $e->getMessage() : 'Erreur interne du serveur'
            ], 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }
}
