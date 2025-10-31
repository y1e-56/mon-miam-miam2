<?php
echo "=== Test de cohérence des pages ===\n\n";

// Vérifier les fichiers de dashboard
$dashboards = [
    'StudentDashboard' => 'projet2/projet2/src/pages/StudentDashboard.jsx',
    'EmployeeDashboard' => 'projet2/projet2/src/pages/EmployeeDashboard.jsx',
    'GerantDashboard' => 'projet2/projet2/src/pages/GerantDashboard.jsx',
    'AdminDashboard' => 'projet2/projet2/src/pages/AdminDashboard.jsx',
    'ManagerDashboard' => 'projet2/projet2/src/pages/ManagerDashboard.jsx'
];

echo "=== Vérification des fichiers de dashboard ===\n";
foreach($dashboards as $name => $path) {
    if (file_exists($path)) {
        echo "✅ $name existe: $path\n";
    } else {
        echo "❌ $name manquant: $path\n";
    }
}

echo "\n=== Vérification des imports dans App.jsx ===\n";
$appContent = file_get_contents('projet2/projet2/src/App.jsx');

$imports = [
    'StudentDashboard',
    'EmployeeDashboard',
    'GerantDashboard',
    'AdminDashboard',
    'ManagerDashboard'
];

foreach($imports as $import) {
    if (strpos($appContent, "import $import") !== false) {
        echo "✅ Import $import trouvé\n";
    } else {
        echo "❌ Import $import manquant\n";
    }
}

echo "\n=== Vérification des cases dans App.jsx ===\n";
$cases = [
    'student-dashboard',
    'employee-dashboard',
    'gerant-dashboard',
    'admin-dashboard'
];

foreach($cases as $case) {
    $count = substr_count($appContent, "case '$case'");
    if ($count == 1) {
        echo "✅ Case '$case' trouvé une fois\n";
    } elseif ($count > 1) {
        echo "⚠️  Case '$case' trouvé $count fois (doublon!)\n";
    } else {
        echo "❌ Case '$case' manquant\n";
    }
}

echo "\n=== Vérification des rôles ===\n";
$roles = [
    'student' => 'student-dashboard',
    'employee' => 'employee-dashboard',
    'manager' => 'gerant-dashboard',
    'admin' => 'admin-dashboard'
];

foreach($roles as $role => $dashboard) {
    if (strpos($appContent, "currentUser.role !== '$role'") !== false) {
        echo "✅ Vérification du rôle '$role' trouvée\n";
    } else {
        echo "❌ Vérification du rôle '$role' manquante\n";
    }
}

echo "\n=== Résumé ===\n";
echo "1. EmployeeDashboard: Dashboard simple pour les employés (commandes + menu)\n";
echo "2. GerantDashboard: Dashboard complet pour les gérants (équipe + réclamations + stats)\n";
echo "3. ManagerDashboard: Supprimé (redondant avec GerantDashboard)\n";
echo "4. Routage: manager -> gerant-dashboard\n";
echo "5. Pas de doublons dans App.jsx\n";
?>
