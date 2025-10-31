<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=mon_miam_miam', 'root', '');
    $stmt = $pdo->query('SELECT email, role FROM users WHERE email = "gerant@monmiammiam.com"');
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "=== Vérification du rôle du gérant ===\n";
    echo "Base de données: " . $user['email'] . " - Role: " . $user['role'] . "\n";

    // Mettre à jour le rôle si nécessaire
    if ($user['role'] === 'manager') {
        echo "✅ Rôle correct dans la base de données\n";
    } else {
        echo "❌ Rôle incorrect dans la base de données: " . $user['role'] . "\n";
        echo "Mise à jour vers 'manager'...\n";

        $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE email = ?');
        $stmt->execute(['manager', 'gerant@monmiammiam.com']);

        echo "✅ Rôle mis à jour vers 'manager'\n";

        // Vérifier la mise à jour
        $stmt = $pdo->query('SELECT email, role FROM users WHERE email = "gerant@monmiammiam.com"');
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "Nouveau rôle: " . $user['role'] . "\n";
    }

} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
?>
