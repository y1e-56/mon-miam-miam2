<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\GameHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    /**
     * Jouer à la roue de la chance
     */
    public function playSpinWheel(Request $request)
    {
        $user = Auth::user();
        $cost = 5; // Coût en points

        // Vérifier si l'utilisateur a assez de points
        if ($user->loyalty_points < $cost) {
            return response()->json([
                'success' => false,
                'message' => 'Points insuffisants pour jouer'
            ], 400);
        }

        // Configuration des segments de la roue
        $segments = [
            ['label' => '15 pts', 'value' => 15, 'probability' => 0.1],
            ['label' => 'Échec', 'value' => 0, 'probability' => 0.25],
            ['label' => '1 pt', 'value' => 1, 'probability' => 0.25],
            ['label' => 'Nouvel essai', 'value' => 'retry', 'probability' => 0.15],
            ['label' => '5 pts', 'value' => 5, 'probability' => 0.15],
            ['label' => 'Échec', 'value' => 0, 'probability' => 0.1]
        ];

        // Sélectionner un segment basé sur les probabilités
        $random = mt_rand() / mt_getrandmax();
        $cumulative = 0;
        $selectedSegment = $segments[0];

        foreach ($segments as $segment) {
            $cumulative += $segment['probability'];
            if ($random <= $cumulative) {
                $selectedSegment = $segment;
                break;
            }
        }

        DB::beginTransaction();
        try {
            // Calculer les points gagnés
            $pointsWon = 0;
            $netPoints = -$cost; // Par défaut, on perd le coût

            if ($selectedSegment['value'] === 'retry') {
                // Nouvel essai gratuit - pas de déduction
                $netPoints = 0;
            } elseif ($selectedSegment['value'] > 0) {
                $pointsWon = $selectedSegment['value'];
                $netPoints = $pointsWon - $cost;
            }

            // Mettre à jour les points de l'utilisateur
            $user->loyalty_points += $netPoints;
            $user->save();

            // Enregistrer l'historique du jeu
            GameHistory::create([
                'user_id' => $user->id,
                'game_type' => 'spin_wheel',
                'cost' => $cost,
                'points_won' => $pointsWon,
                'net_points' => $netPoints,
                'result' => $selectedSegment['label'],
                'game_data' => json_encode($selectedSegment)
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'result' => $selectedSegment,
                'cost' => $cost,
                'points_won' => $pointsWon,
                'net_points' => $netPoints,
                'new_balance' => $user->loyalty_points,
                'message' => $selectedSegment['value'] === 'retry' ?
                    'Nouvel essai gratuit !' :
                    ($pointsWon > 0 ? "Vous avez gagné {$pointsWon} points !" : 'Dommage, essayez encore !')
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du jeu'
            ], 500);
        }
    }

    /**
     * Jouer au quiz du chef
     */
    public function playChefQuiz(Request $request)
    {
        $user = Auth::user();
        $cost = 10; // Coût en points

        // Vérifier si l'utilisateur a assez de points
        if ($user->loyalty_points < $cost) {
            return response()->json([
                'success' => false,
                'message' => 'Points insuffisants pour jouer'
            ], 400);
        }

        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:10',
            'total_questions' => 'required|integer|min:1|max:20'
        ]);

        $score = $validated['score'];
        $totalQuestions = $validated['total_questions'];
        $percentage = ($score / $totalQuestions) * 100;

        // Calculer les points gagnés selon le barème
        $pointsWon = 0;
        if ($percentage >= 90) $pointsWon = 20;
        elseif ($percentage >= 70) $pointsWon = 15;
        elseif ($percentage >= 50) $pointsWon = 10;
        elseif ($percentage >= 30) $pointsWon = 5;

        $netPoints = $pointsWon - $cost;

        DB::beginTransaction();
        try {
            // Mettre à jour les points de l'utilisateur
            $user->loyalty_points += $netPoints;
            $user->save();

            // Enregistrer l'historique du jeu
            GameHistory::create([
                'user_id' => $user->id,
                'game_type' => 'chef_quiz',
                'cost' => $cost,
                'points_won' => $pointsWon,
                'net_points' => $netPoints,
                'result' => "Score: {$score}/{$totalQuestions} ({$percentage}%)",
                'game_data' => json_encode([
                    'score' => $score,
                    'total_questions' => $totalQuestions,
                    'percentage' => $percentage
                ])
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'score' => $score,
                'total_questions' => $totalQuestions,
                'percentage' => $percentage,
                'cost' => $cost,
                'points_won' => $pointsWon,
                'net_points' => $netPoints,
                'new_balance' => $user->loyalty_points,
                'message' => $pointsWon > 0 ?
                    "Excellent ! Vous avez gagné {$pointsWon} points !" :
                    'Dommage, essayez encore !'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du jeu'
            ], 500);
        }
    }

    /**
     * Récupérer l'historique des jeux de l'utilisateur
     */
    public function getGameHistory(Request $request)
    {
        $user = Auth::user();
        $limit = $request->get('limit', 20);

        $history = GameHistory::where('user_id', $user->id)
            ->where('hidden_from_user', false)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'history' => $history,
            'total_games' => GameHistory::where('user_id', $user->id)->count()
        ]);
    }

    /**
     * Récupérer les statistiques des jeux
     */
    public function getGameStats(Request $request)
    {
        $user = Auth::user();

        $stats = GameHistory::where('user_id', $user->id)
            ->where('hidden_from_user', false)
            ->selectRaw('
                game_type,
                COUNT(*) as total_games,
                SUM(cost) as total_cost,
                SUM(points_won) as total_won,
                SUM(net_points) as net_result,
                AVG(points_won) as avg_points_per_game
            ')
            ->groupBy('game_type')
            ->get();

        $overallStats = GameHistory::where('user_id', $user->id)
            ->where('hidden_from_user', false)
            ->selectRaw('
                COUNT(*) as total_games,
                SUM(cost) as total_cost,
                SUM(points_won) as total_won,
                SUM(net_points) as net_result
            ')
            ->first();

        return response()->json([
            'success' => true,
            'by_game_type' => $stats,
            'overall' => $overallStats
        ]);
    }
}
