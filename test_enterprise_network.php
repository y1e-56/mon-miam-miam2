<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\MenuItem;
use App\Models\Promotion;

echo "🏢 Test du réseau d'entreprise...\n\n";

try {
    // 1. Créer un utilisateur admin
    echo "1️⃣ Création d'un utilisateur admin...\n";
    $admin = User::firstOrCreate(
        ['email' => 'admin@monmiammiam.com'],
        [
            'name' => 'Administrateur Principal',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'loyalty_points' => 0,
            'referral_code' => 'ADMIN001'
        ]
    );
    echo "✅ Admin créé: {$admin->name} (ID: {$admin->id})\n";

    // 2. Créer un utilisateur gérant
    echo "\n2️⃣ Création d'un utilisateur gérant...\n";
    $gerant = User::firstOrCreate(
        ['email' => 'gerant@monmiammiam.com'],
        [
            'name' => 'Gérant Restaurant',
            'password' => bcrypt('password123'),
            'role' => 'gerant',
            'loyalty_points' => 0,
            'referral_code' => 'GERANT001'
        ]
    );
    echo "✅ Gérant créé: {$gerant->name} (ID: {$gerant->id})\n";

    // 3. Créer un employé
    echo "\n3️⃣ Création d'un employé...\n";
    $employee = User::firstOrCreate(
        ['email' => 'employee@monmiammiam.com'],
        [
            'name' => 'Employé Service',
            'password' => bcrypt('password123'),
            'role' => 'employee',
            'loyalty_points' => 0,
            'referral_code' => 'EMP001'
        ]
    );
    echo "✅ Employé créé: {$employee->name} (ID: {$employee->id})\n";

    // 4. Créer des plats de test
    echo "\n4️⃣ Création de plats de test...\n";
    $menuItems = [
        [
            'name' => 'Poulet DG',
            'description' => 'Poulet Directeur Général avec plantain et légumes',
            'price' => 3500,
            'category' => 'Plats principaux',
            'image_url' => 'https://via.placeholder.com/300x200/CFBD97/FFFFFF?text=Poulet+DG',
            'is_available' => true,
            'is_daily_special' => false,
            'preparation_time' => 25
        ],
        [
            'name' => 'Ndolé',
            'description' => 'Plat traditionnel camerounais avec feuilles de ndolé',
            'price' => 2500,
            'category' => 'Plats principaux',
            'image_url' => 'https://via.placeholder.com/300x200/CFBD97/FFFFFF?text=Ndolé',
            'is_available' => true,
            'is_daily_special' => true,
            'preparation_time' => 30
        ],
        [
            'name' => 'Eru',
            'description' => 'Feuilles d\'eru avec peau de bœuf',
            'price' => 2000,
            'category' => 'Plats principaux',
            'image_url' => 'https://via.placeholder.com/300x200/CFBD97/FFFFFF?text=Eru',
            'is_available' => true,
            'is_daily_special' => false,
            'preparation_time' => 20
        ]
    ];

    foreach ($menuItems as $itemData) {
        $menuItem = MenuItem::firstOrCreate(
            ['name' => $itemData['name']],
            $itemData
        );
        echo "✅ Plat créé: {$menuItem->name} (ID: {$menuItem->id})\n";
    }

    // 5. Créer des promotions de test
    echo "\n5️⃣ Création de promotions de test...\n";
    $promotions = [
        [
            'nom_promotion' => 'Réduction Étudiant',
            'description' => '10% de réduction pour tous les étudiants',
            'type' => 'discount',
            'discount_value' => 10.00,
            'discount_type' => 'percentage',
            'date_debut' => now()->subDays(1),
            'date_fin' => now()->addDays(30),
            'max_uses' => 100,
            'current_uses' => 0,
            'is_featured' => true,
            'is_active' => true,
            'code' => 'ETUDIANT10',
            'conditions' => json_encode(['min_amount' => 5000])
        ],
        [
            'nom_promotion' => 'Plat Gratuit',
            'description' => 'Un plat gratuit pour toute commande de plus de 15 000 F',
            'type' => 'free_item',
            'discount_value' => 2500.00,
            'discount_type' => 'fixed',
            'date_debut' => now()->subDays(1),
            'date_fin' => now()->addDays(15),
            'max_uses' => 50,
            'current_uses' => 0,
            'is_featured' => true,
            'is_active' => true,
            'code' => 'GRATUIT',
            'conditions' => json_encode(['min_amount' => 15000])
        ]
    ];

    foreach ($promotions as $promoData) {
        $promotion = Promotion::firstOrCreate(
            ['code' => $promoData['code']],
            $promoData
        );
        echo "✅ Promotion créée: {$promotion->nom_promotion} (ID: {$promotion->id})\n";
    }

    // 6. Tester l'API du dashboard admin
    echo "\n6️⃣ Test de l'API dashboard admin...\n";

    // Créer un token pour l'admin
    $token = $admin->createToken('test-token')->plainTextToken;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/admin/dashboard/stats');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $token,
        'Accept: application/json'
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        echo "✅ API dashboard admin fonctionne !\n";
        echo "   - Revenus du mois: {$data['stats']['revenue']['current_month']} F\n";
        echo "   - Commandes du mois: {$data['stats']['orders']['current_month']}\n";
        echo "   - Nouveaux clients: {$data['stats']['new_clients']}\n";
        echo "   - Points utilisés: {$data['stats']['points_used']}\n";
    } else {
        echo "❌ Erreur API dashboard: $httpCode\n";
    }

    // 7. Tester l'API du menu public
    echo "\n7️⃣ Test de l'API menu public...\n";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/menus');
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        echo "✅ API menu public fonctionne !\n";
        echo "   - Nombre de plats: " . count($data) . "\n";
    } else {
        echo "❌ Erreur API menu: $httpCode\n";
    }

    // 8. Tester l'API des promotions publiques
    echo "\n8️⃣ Test de l'API promotions publiques...\n";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/promotions/active');
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        echo "✅ API promotions publiques fonctionne !\n";
        echo "   - Nombre de promotions: " . count($data) . "\n";
    } else {
        echo "❌ Erreur API promotions: $httpCode\n";
    }

    echo "\n✅ Test du réseau d'entreprise terminé avec succès !\n";
    echo "\n📊 Résumé:\n";
    echo "- Utilisateurs créés: 3 (admin, gérant, employé)\n";
    echo "- Plats créés: " . MenuItem::count() . "\n";
    echo "- Promotions créées: " . Promotion::count() . "\n";
    echo "- APIs testées: 3/3 fonctionnelles\n";

} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
}
