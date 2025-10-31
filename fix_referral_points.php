<?php

/**
 * Script de correction des points de parrainage manquants
 *
 * Usage:
 *   php fix_referral_points.php                    # Corrige tous les utilisateurs concernés
 *   php fix_referral_points.php guydudu          # Corrige uniquement "guydudu"
 *   php fix_referral_points.php --check          # Vérifie uniquement sans corriger
 */

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Referral;

// Charger l'environnement Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Configuration
$fixMode = !in_array('--check', $argv ?? []);
$specificUser = $argv[1] ?? null;

if (!$fixMode) {
    echo "🔍 MODE VÉRIFICATION (--check activé)\n";
    echo "   Aucune modification ne sera effectuée.\n\n";
}

echo "=== Script de correction des points de parrainage ===\n\n";

// Trouver les utilisateurs concernés
$query = User::whereHas('referralsReceived', function ($q) {
    $q->where('status', 'en attente')
      ->orWhere(function ($q2) {
          $q2->where('status', 'en attente')
             ->where('points_awarded', 0);
      });
})->where('loyalty_points', '<', 10);

if ($specificUser) {
    $query->where(function ($q) use ($specificUser) {
        $q->where('name', 'like', "%{$specificUser}%")
          ->orWhere('email', 'like', "%{$specificUser}%");
    });
    echo "🔎 Recherche de l'utilisateur : {$specificUser}\n";
}

$users = $query->get();

if ($users->isEmpty()) {
    echo "✅ Aucun utilisateur trouvé nécessitant une correction.\n";
    exit(0);
}

echo "📋 " . $users->count() . " utilisateur(s) trouvé(s) :\n\n";

$fixed = 0;
$errors = 0;

foreach ($users as $user) {
    echo "👤 Utilisateur : {$user->name} (ID: {$user->id})\n";
    echo "   Email : {$user->email}\n";
    echo "   Points actuels : {$user->loyalty_points}\n";

    // Trouver le referral en attente
    $referral = Referral::where('referred_id', $user->id)
        ->where('status', 'en attente')
        ->first();

    if ($referral) {
        echo "   ✅ Code de parrainage trouvé (Parrain: {$referral->referrer->name})\n";
        echo "   📅 Date : {$referral->referral_date}\n";

        // Calculer les points manquants
        $pointsMissing = 10 - $user->loyalty_points;

        if ($pointsMissing > 0) {
            echo "   ⚠️  Points manquants : {$pointsMissing} points\n";

            if ($fixMode) {
                try {
                    DB::beginTransaction();

                    // Créditer les points manquants
                    $user->addLoyaltyPoints($pointsMissing);
                    $user->refresh();

                    echo "   ✅ Points crédités : +{$pointsMissing} points\n";
                    echo "   💰 Nouveau solde : {$user->loyalty_points} points\n";

                    DB::commit();
                    $fixed++;
                } catch (\Exception $e) {
                    DB::rollBack();
                    echo "   ❌ Erreur lors de la correction : " . $e->getMessage() . "\n";
                    $errors++;
                }
            } else {
                echo "   ⏸️  Correction non effectuée (mode vérification)\n";
            }
        } else {
            echo "   ✅ Points déjà crédités correctement\n";
        }
    } else {
        echo "   ⚠️  Aucun code de parrainage trouvé pour cet utilisateur\n";

        // Chercher s'il y a un referral avec statut différent
        $anyReferral = Referral::where('referred_id', $user->id)->first();
        if ($anyReferral) {
            echo "   📝 Référence trouvée (statut: {$anyReferral->status})\n";
            if ($anyReferral->status === 'récompensé' && $anyReferral->points_awarded === 0) {
                echo "   ⚠️  Statut 'récompensé' mais points_awarded = 0 (incohérence)\n";
            }
        }
    }

    echo "\n";
}

// Résumé
echo "=== Résumé ===\n";
echo "📊 Utilisateurs analysés : " . $users->count() . "\n";

if ($fixMode) {
    echo "✅ Utilisateurs corrigés : {$fixed}\n";
    if ($errors > 0) {
        echo "❌ Erreurs : {$errors}\n";
    }

    if ($fixed > 0) {
        echo "\n🎉 Correction terminée avec succès !\n";
    }
} else {
    echo "ℹ️  Mode vérification : aucune modification effectuée\n";
    echo "   Pour appliquer les corrections, exécutez sans --check\n";
}

echo "\n";

