<?php
echo "=== Test du routage des rôles ===\n";

// Simuler la logique de routage
$dashboards = [
    'student' => 'student-dashboard',
    'employee' => 'employee-dashboard',
    'manager' => 'gerant-dashboard',  // Le rôle 'manager' va vers 'gerant-dashboard'
    'admin' => 'admin-dashboard'
];

$testUsers = [
    ['email' => 'employee@monmiammiam.com', 'role' => 'employee'],
    ['email' => 'gerant@monmiammiam.com', 'role' => 'manager']
];

foreach($testUsers as $user) {
    $dashboard = $dashboards[$user['role']] ?? 'home';
    echo "Utilisateur: " . $user['email'] . " (rôle: " . $user['role'] . ") -> Dashboard: " . $dashboard . "\n";
}

echo "\n=== Résultat attendu ===\n";
echo "Bouton 'Employé' (employee@monmiammiam.com) -> employee-dashboard\n";
echo "Bouton 'Gérant' (gerant@monmiammiam.com) -> gerant-dashboard\n";
?>
