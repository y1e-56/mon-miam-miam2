<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\MenuItem;

echo "🖼️ Mise à jour des images avec des noms spécifiques...\n\n";

$menuItems = MenuItem::all();

// Images spécifiques basées sur les noms et catégories
$specificImages = [
    // Boissons
    'aut' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=300&h=200&fit=crop', // Jus d'orange
    'itaque' => 'https://images.unsplash.com/photo-1571934811356-5cc061b6821f?w=300&h=200&fit=crop', // Coca-Cola
    'illum' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=300&h=200&fit=crop', // Eau minérale
    'doloribus' => 'https://images.unsplash.com/photo-1571934811356-5cc061b6821f?w=300&h=200&fit=crop', // Boisson gazeuse
    'unde' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=300&h=200&fit=crop', // Jus de fruits
    'quia' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=300&h=200&fit=crop', // Eau plate

    // Entrées
    'totam' => 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?w=300&h=200&fit=crop', // Salade
    'accusamus' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=300&h=200&fit=crop', // Soupe
    'explicabo' => 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?w=300&h=200&fit=crop', // Entrée froide

    // Desserts
    'reprehenderit' => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=300&h=200&fit=crop', // Gâteau
];

// Images par catégorie (fallback)
$categoryImages = [
    'Boisson' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=300&h=200&fit=crop',
    'Entrée' => 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?w=300&h=200&fit=crop',
    'Dessert' => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=300&h=200&fit=crop',
    'Plats principaux' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?w=300&h=200&fit=crop',
    'Snacks' => 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?w=300&h=200&fit=crop'
];

echo "📋 Mise à jour des images:\n";

foreach ($menuItems as $item) {
    // Utiliser l'image spécifique si disponible, sinon l'image de catégorie
    $imageUrl = $specificImages[$item->name] ?? $categoryImages[$item->category] ?? $categoryImages['Plats principaux'];

    $item->image_url = $imageUrl;
    $item->save();

    echo "✅ {$item->name} ({$item->category}) → Image mise à jour\n";
}

echo "\n🎯 Résultat:\n";
echo "📸 Toutes les images ont été mises à jour avec des images spécifiques!\n";

echo "\n📋 Vérification:\n";
foreach ($menuItems as $item) {
    echo "• {$item->name} ({$item->category})\n";
    echo "  Image: " . substr($item->image_url, 0, 50) . "...\n\n";
}

echo "🚀 Maintenant testez le frontend pour voir les images spécifiques!\n";

