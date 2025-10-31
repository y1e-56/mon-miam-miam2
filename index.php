<?php
// index.php - Page d'accueil de l'API
header('Content-Type: application/json');
echo json_encode([
    'api_name' => 'Mon Miam Miam API',
    'version' => '1.0',
    'endpoints' => [
        '/server.php' => 'Statut du serveur',
        '/api/users.php' => 'Gestion des utilisateurs',
        '/api/products.php' => 'Gestion des produits'
    ]
]);
?>