<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\MenuItem;

echo "🔍 Vérification des images du menu...\n\n";

$menuItems = MenuItem::all();

echo "📊 Nombre total d'éléments: " . $menuItems->count() . "\n";
echo "📸 Éléments avec image_url: " . $menuItems->where('image_url', '!=', null)->count() . "\n";
echo "❌ Éléments sans image_url: " . $menuItems->where('image_url', null)->count() . "\n\n";

echo "📋 Détails des éléments:\n";
foreach ($menuItems as $item) {
    echo "• {$item->name}\n";
    echo "  Image URL: " . ($item->image_url ?: 'NULL') . "\n";
    echo "  Catégorie: {$item->category}\n";
    echo "  Prix: {$item->price} F\n\n";
}

echo "💡 Solution: Ajoutons des URLs d'images de démonstration...\n\n";

// Images de démonstration par catégorie
$demoImages = [
    'Boisson' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=300&h=200&fit=crop',
    'Entrée' => 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?w=300&h=200&fit=crop',
    'Plats principaux' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?w=300&h=200&fit=crop',
    'Desserts' => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=300&h=200&fit=crop',
    'Snacks' => 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?w=300&h=200&fit=crop'
];

// Mettre à jour les éléments sans image
$updated = 0;
foreach ($menuItems as $item) {
    if (!$item->image_url) {
        $imageUrl = $demoImages[$item->category] ?? $demoImages['Plats principaux'];
        $item->image_url = $imageUrl;
        $item->save();
        $updated++;
        echo "✅ Mis à jour: {$item->name} → {$imageUrl}\n";
    }
}

echo "\n🎯 Résultat:\n";
echo "📸 Éléments mis à jour: {$updated}\n";
echo "📸 Total avec images: " . MenuItem::where('image_url', '!=', null)->count() . "\n";

echo "\n🚀 Maintenant testez le frontend:\n";
echo "1. Ouvrez: http://localhost:3001\n";
echo "2. Connectez-vous en tant qu'étudiant\n";
echo "3. Allez au menu\n";
echo "4. Les images devraient maintenant s'afficher!\n";

