<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash as HashFacade;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->only(['name', 'email', 'password', 'password_confirmation', 'phone', 'referral_code']);

        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required','string','min:8','confirmed'],
            'password_confirmation' => 'required|string|min:8',
            'phone' => 'nullable|string',
            'referral_code' => 'nullable|string|exists:users,referral_code',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Generate unique referral code
        do {
            $code = Str::upper(Str::random(8));
        } while (User::where('referral_code', $code)->exists());

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => HashFacade::make($data['password']),
            'phone' => $data['phone'] ?? null,
            'referral_code' => $code,
            'role' => 'student', // Rôle par défaut pour les nouveaux utilisateurs
            'loyalty_points' => 0, // Points de fidélité initiaux
        ]);

        // Traiter le code de parrainage si fourni
        if (!empty($data['referral_code'])) {
            $this->processReferralCode($user, $data['referral_code']);
        }

        // create token (Sanctum)
        $token = $user->createToken('api-token')->plainTextToken ?? null;

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'loyalty_points' => $user->loyalty_points,
                'referral_code' => $user->referral_code,
                'created_at' => $user->created_at
            ],
            'token' => $token
        ], 201);
    }

    /**
     * Traite le code de parrainage lors de l'inscription
     */
    private function processReferralCode(User $user, string $referralCode)
    {
        // Trouver le parrain par son code
        $referrer = User::where('referral_code', $referralCode)->first();

        if (!$referrer) {
            return; // Code invalide, on ignore silencieusement
        }

        // Vérifier qu'on ne peut pas se parrainer soi-même
        if ($referrer->id === $user->id) {
            return;
        }

        // Créer l'enregistrement de parrainage
        \App\Models\Referral::create([
            'referrer_id' => $referrer->id,
            'referred_id' => $user->id,
            'referral_date' => now(),
            'points_awarded' => 0,
            'status' => 'en attente',
        ]);

        // Donner des points bonus à l'utilisateur qui s'inscrit
        $user->addLoyaltyPoints(10); // 10 points bonus pour l'inscription avec code

        // Recharger le user pour s'assurer que les points sont à jour dans la réponse
        $user->refresh();
    }
}
