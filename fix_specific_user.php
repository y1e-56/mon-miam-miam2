<?php

/**
 * Script simple pour corriger les points d'un utilisateur spécifique
 * Usage: php fix_specific_user.php email@example.com
 */

require __DIR__ . '/vendor/autoload.php';

use App\Models\User;
use App\Models\Referral;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$email = $argv[1] ?? null;

if (!$email) {
    echo "❌ Usage: php fix_specific_user.php email@example.com\n";
    echo "   Exemple: php fix_specific_user.php guydudu@example.com\n";
    exit(1);
}

// Trouver l'utilisateur
$user = User::where('email', $email)
    ->orWhere('name', 'like', "%{$email}%")
    ->first();

if (!$user) {
    echo "❌ Utilisateur non trouvé : {$email}\n";
    exit(1);
}

echo "👤 Utilisateur trouvé : {$user->name} (ID: {$user->id})\n";
echo "📧 Email : {$user->email}\n";
echo "💰 Points actuels : {$user->loyalty_points}\n\n";

// Chercher le referral
$referral = Referral::where('referred_id', $user->id)
    ->where('status', 'en attente')
    ->first();

if (!$referral) {
    // Chercher n'importe quel referral
    $referral = Referral::where('referred_id', $user->id)->first();

    if (!$referral) {
        echo "⚠️  Aucun code de parrainage trouvé pour cet utilisateur.\n";
        echo "   Voulez-vous créditer quand même 10 points ? (y/n): ";
        $handle = fopen("php://stdin", "r");
        $line = trim(fgets($handle));
        fclose($handle);

        if (strtolower($line) !== 'y') {
            echo "❌ Annulé.\n";
            exit(0);
        }

        // Créditer directement 10 points
        $user->addLoyaltyPoints(10);
        $user->refresh();
        echo "✅ 10 points crédités directement.\n";
        echo "💰 Nouveau solde : {$user->loyalty_points} points\n";
        exit(0);
    }

    echo "⚠️  Référence trouvée mais statut : {$referral->status}\n";
    if ($referral->status === 'récompensé') {
        echo "   Points déjà attribués : {$referral->points_awarded}\n";
    }
} else {
    echo "✅ Code de parrainage trouvé (statut: en attente)\n";
    echo "👥 Parrain : {$referral->referrer->name}\n";
    echo "📅 Date : {$referral->referral_date}\n\n";
}

// Calculer les points manquants
$pointsShouldHave = 10; // Points de parrainage à l'inscription
$pointsMissing = max(0, $pointsShouldHave - $user->loyalty_points);

if ($pointsMissing > 0) {
    echo "⚠️  Points manquants : {$pointsMissing} points\n";
    echo "   Voulez-vous créditer {$pointsMissing} points ? (y/n): ";

    $handle = fopen("php://stdin", "r");
    $line = trim(fgets($handle));
    fclose($handle);

    if (strtolower($line) !== 'y') {
        echo "❌ Annulé.\n";
        exit(0);
    }

    try {
        \DB::beginTransaction();

        // Créditer les points
        $user->addLoyaltyPoints($pointsMissing);
        $user->refresh();

        echo "✅ {$pointsMissing} points crédités avec succès !\n";
        echo "💰 Nouveau solde : {$user->loyalty_points} points\n";

        \DB::commit();

        if ($referral && $referral->status === 'en attente') {
            echo "✅ Référence conservée (statut: en attente)\n";
            echo "   Les points du parrain seront crédités lors de sa première commande.\n";
        }

    } catch (\Exception $e) {
        \DB::rollBack();
        echo "❌ Erreur : " . $e->getMessage() . "\n";
        exit(1);
    }
} else {
    echo "✅ Points déjà corrects ({$user->loyalty_points} points)\n";
}

echo "\n🎉 Terminé !\n";

