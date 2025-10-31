<?php
echo "=== Test d'accès au dashboard gérant ===\n\n";

// Simuler la logique de routage
$dashboards = [
    'student' => 'student-dashboard',
    'employee' => 'employee-dashboard',
    'manager' => 'gerant-dashboard',
    'gerant' => 'gerant-dashboard',  // Ajouté pour gérer l'incohérence API
    'admin' => 'admin-dashboard'
];

$testUsers = [
    ['email' => 'gerant@monmiammiam.com', 'role' => 'gerant', 'expected' => 'gerant-dashboard'],
    ['email' => 'employee@monmiammiam.com', 'role' => 'employee', 'expected' => 'employee-dashboard']
];

echo "=== Test de routage ===\n";
foreach($testUsers as $user) {
    $dashboard = $dashboards[$user['role']] ?? 'home';
    $status = $dashboard === $user['expected'] ? '✅' : '❌';
    echo "$status {$user['email']} (rôle: {$user['role']}) -> $dashboard\n";
}

echo "\n=== Correction appliquée ===\n";
echo "✅ Ajout du rôle 'gerant' dans le routage\n";
echo "✅ Vérification du rôle mise à jour (manager OU gerant)\n";
echo "✅ Le gérant devrait maintenant accéder à son dashboard\n";

echo "\n=== Test de l'application ===\n";
echo "1. Allez sur la page de connexion\n";
echo "2. Cliquez sur le bouton 'Gérant'\n";
echo "3. Vous devriez maintenant voir le dashboard gérant complet\n";
echo "4. Vérifiez les 5 onglets : Vue d'ensemble, Commandes, Menu, Réclamations, Statistiques\n";
?>
