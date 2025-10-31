<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🧪 Test de l'API Menu pour le frontend...\n\n";

// Test de l'endpoint menu
use Illuminate\Support\Facades\Http;

echo "🌐 Test de l'API /api/menus...\n";

try {
    $response = Http::get('http://localhost:8000/api/menus');

    echo "📊 Status Code: " . $response->status() . "\n";

    if ($response->successful()) {
        $menuData = $response->json();

        echo "📄 Nombre d'éléments de menu: " . count($menuData) . "\n\n";

        if (count($menuData) > 0) {
            echo "✅ Menu chargé avec succès!\n";
            echo "📋 Premiers éléments du menu:\n";

            foreach (array_slice($menuData, 0, 3) as $index => $item) {
                echo "   " . ($index + 1) . ". {$item['name']} - {$item['price']} F\n";
                echo "      Catégorie: {$item['category']}\n";
                echo "      Disponible: " . ($item['is_available'] ? 'Oui' : 'Non') . "\n\n";
            }
        } else {
            echo "⚠️ Le menu est vide!\n";
        }

        echo "📄 Structure complète du premier élément:\n";
        echo json_encode($menuData[0] ?? [], JSON_PRETTY_PRINT) . "\n";

    } else {
        echo "❌ Erreur API: " . $response->status() . "\n";
        echo "📄 Response: " . $response->body() . "\n";
    }

} catch (Exception $e) {
    echo "❌ Erreur lors du test: " . $e->getMessage() . "\n";
}

// Vérifier aussi la base de données directement
echo "\n🔍 Vérification directe en base de données...\n";

use App\Models\MenuItem;

$menuItems = MenuItem::all();

echo "📊 Nombre d'éléments en base: " . $menuItems->count() . "\n";

if ($menuItems->count() > 0) {
    echo "✅ Données présentes en base!\n";
    echo "📋 Premiers éléments:\n";

    foreach ($menuItems->take(3) as $index => $item) {
        echo "   " . ($index + 1) . ". {$item->name} - {$item->price} F\n";
        echo "      Catégorie: {$item->category}\n";
        echo "      Disponible: " . ($item->is_available ? 'Oui' : 'Non') . "\n\n";
    }
} else {
    echo "❌ Aucun élément de menu en base de données!\n";
    echo "💡 Créons quelques éléments de menu de test...\n";

    $testItems = [
        [
            'name' => 'Poulet Braisé',
            'description' => 'Poulet braisé aux épices avec accompagnement',
            'price' => 2500,
            'category' => 'Plats principaux',
            'is_available' => true,
            'is_daily_special' => false,
            'image_url' => 'https://example.com/poulet.jpg'
        ],
        [
            'name' => 'Riz au Poisson',
            'description' => 'Riz parfumé avec poisson frais et légumes',
            'price' => 2000,
            'category' => 'Plats principaux',
            'is_available' => true,
            'is_daily_special' => true,
            'image_url' => 'https://example.com/riz-poisson.jpg'
        ],
        [
            'name' => 'Jus de Fruits',
            'description' => 'Jus de fruits frais de saison',
            'price' => 500,
            'category' => 'Boissons',
            'is_available' => true,
            'is_daily_special' => false,
            'image_url' => 'https://example.com/jus.jpg'
        ]
    ];

    foreach ($testItems as $itemData) {
        MenuItem::create($itemData);
        echo "✅ Créé: {$itemData['name']}\n";
    }

    echo "\n🎯 Maintenant testez à nouveau l'API!\n";
}

echo "\n🎯 Pour tester le frontend:\n";
echo "1. Ouvrez: http://localhost:3001\n";
echo "2. Connectez-vous en tant qu'étudiant\n";
echo "3. Cliquez sur 'Commander' dans le dashboard\n";
echo "4. Le menu devrait s'afficher\n";

