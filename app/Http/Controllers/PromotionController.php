<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promotion;
use App\Models\User;

class PromotionController extends Controller
{
    /**
     * Créer une nouvelle promotion
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom_promotion' => 'required|string|max:255',
            'type' => 'required|in:discount,event,game',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'banner_color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_featured' => 'boolean',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'code' => 'nullable|string|unique:promotions,code',
            'discount_amount' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'game_rules' => 'nullable|array',
            'points_reward' => 'nullable|integer|min:0'
        ]);

        $promotion = Promotion::create($request->all());

        return response()->json([
            'message' => 'Promotion créée avec succès',
            'promotion' => $promotion
        ], 201);
    }

    /**
     * Liste des promotions avec filtres
     */
    public function index(Request $request)
    {
        $query = Promotion::query();

        // Filtres
        if ($request->has('type')) {
            $query->ofType($request->type);
        }

        if ($request->has('active') && $request->active) {
            $query->active();
        }

        if ($request->has('featured') && $request->featured) {
            $query->featured();
        }

        $promotions = $query->orderBy('is_featured', 'desc')
                           ->orderBy('date_debut', 'desc')
                           ->get();

        return response()->json($promotions);
    }

    /**
     * Promotions actives pour la page d'accueil
     */
    public function getActivePromotions()
    {
        $promotions = Promotion::active()
            ->featured()
            ->orderBy('date_debut', 'desc')
            ->limit(5)
            ->get();

        return response()->json($promotions);
    }

    /**
     * Événements spéciaux
     */
    public function getEvents()
    {
        $events = Promotion::active()
            ->ofType('event')
            ->orderBy('date_debut', 'desc')
            ->get();

        return response()->json($events);
    }

    /**
     * Mini-jeux disponibles
     */
    public function getGames()
    {
        $games = Promotion::active()
            ->ofType('game')
            ->orderBy('date_debut', 'desc')
            ->get();

        return response()->json($games);
    }

    /**
     * Participer à un événement/mini-jeu
     */
    public function participateInEvent(Request $request, $id)
    {
        $request->validate([
            'participation_data' => 'nullable|array'
        ]);

        $promotion = Promotion::findOrFail($id);

        if (!$promotion->isActive()) {
            return response()->json(['message' => 'Cette promotion n\'est plus active'], 400);
        }

        if ($promotion->type === 'game') {
            // Logique pour les mini-jeux
            $user = auth()->user();
            
            // Vérifier les règles du jeu (exemple basique)
            if ($promotion->game_rules) {
                $rules = $promotion->game_rules;
                
                // Exemple: jeu de devinette
                if (isset($rules['type']) && $rules['type'] === 'guess_number') {
                    $userGuess = $request->input('participation_data.guess');
                    $correctNumber = $rules['correct_number'] ?? 7;
                    
                    if ($userGuess == $correctNumber) {
                        // Récompense gagnée
                        $user->addLoyaltyPoints($promotion->points_reward ?? 10);
                        $promotion->incrementUses();
                        
                        return response()->json([
                            'message' => 'Félicitations ! Vous avez gagné !',
                            'points_earned' => $promotion->points_reward ?? 10,
                            'won' => true
                        ]);
                    } else {
                        return response()->json([
                            'message' => 'Dommage, ce n\'était pas le bon nombre !',
                            'won' => false
                        ]);
                    }
                }
            }
        }

        // Pour les événements simples
        if ($promotion->type === 'event' && $promotion->points_reward) {
            $user = auth()->user();
            $user->addLoyaltyPoints($promotion->points_reward);
            $promotion->incrementUses();
            
            return response()->json([
                'message' => 'Participation enregistrée !',
                'points_earned' => $promotion->points_reward
            ]);
        }

        return response()->json(['message' => 'Participation enregistrée']);
    }

    /**
     * Attribuer une promotion à un utilisateur
     */
    public function assignToUser(Request $request)
    {
        $request->validate([
            'promotion_id' => 'required|exists:promotions,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $promotion = Promotion::find($request->promotion_id);
        
        if (!$promotion->isActive()) {
            return response()->json(['message' => 'Cette promotion n\'est plus active'], 400);
        }

        $promotion->users()->syncWithoutDetaching([$request->user_id]);

        return response()->json(['message' => 'Promotion attribuée avec succès']);
    }

    /**
     * Utiliser un code de promotion
     */
    public function usePromoCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        $promotion = Promotion::where('code', $request->code)->first();

        if (!$promotion) {
            return response()->json(['message' => 'Code de promotion invalide'], 404);
        }

        if (!$promotion->isActive()) {
            return response()->json(['message' => 'Cette promotion n\'est plus active'], 400);
        }

        // Vérifier si l'utilisateur peut utiliser cette promotion
        $user = auth()->user();
        if ($promotion->users()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'Vous avez déjà utilisé cette promotion'], 400);
        }

        return response()->json([
            'message' => 'Code de promotion valide',
            'promotion' => $promotion
        ]);
    }

    /**
     * Statistiques des promotions
     */
    public function getStats()
    {
        $stats = [
            'total_promotions' => Promotion::count(),
            'active_promotions' => Promotion::active()->count(),
            'featured_promotions' => Promotion::featured()->count(),
            'by_type' => Promotion::selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type'),
            'total_uses' => Promotion::sum('current_uses')
        ];

        return response()->json($stats);
    }
}
