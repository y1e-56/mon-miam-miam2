<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=mon_miam_miam', 'root', '');
    $stmt = $pdo->query('SELECT email, role FROM users WHERE email IN ("employee@monmiammiam.com", "gerant@monmiammiam.com")');
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "=== Rôles actuels dans la base de données ===\n";
    foreach($users as $user) {
        echo "Email: " . $user['email'] . " - Role: " . $user['role'] . "\n";
    }

    // Vérifier aussi les autres utilisateurs
    $stmt = $pdo->query('SELECT email, role FROM users');
    $allUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "\n=== Tous les utilisateurs ===\n";
    foreach($allUsers as $user) {
        echo "Email: " . $user['email'] . " - Role: " . $user['role'] . "\n";
    }

} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
?>
