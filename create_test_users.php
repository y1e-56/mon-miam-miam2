<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=mon_miam_miam', 'root', '');

    // Créer les utilisateurs de test s'ils n'existent pas
    $users = [
        [
            'email' => 'employee@monmiammiam.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'role' => 'employee',
            'name' => 'Employé Test',
            'phone' => '0123456789',
            'referral_code' => 'EMP001'
        ],
        [
            'email' => 'gerant@monmiammiam.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'role' => 'manager', // Utiliser 'manager' au lieu de 'gerant'
            'name' => 'Gérant Test',
            'phone' => '0123456790',
            'referral_code' => 'GER001'
        ]
    ];

    foreach($users as $user) {
        // Vérifier si l'utilisateur existe déjà
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$user['email']]);

        if ($stmt->fetch()) {
            echo "Utilisateur " . $user['email'] . " existe déjà\n";
        } else {
            // Créer l'utilisateur
            $stmt = $pdo->prepare('INSERT INTO users (email, password, role, name, phone, referral_code, loyalty_points, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, 0, 1, NOW())');
            $stmt->execute([$user['email'], $user['password'], $user['role'], $user['name'], $user['phone'], $user['referral_code']]);
            echo "Utilisateur " . $user['email'] . " créé avec le rôle " . $user['role'] . "\n";
        }
    }

    // Vérifier les rôles créés
    echo "\n=== Vérification des rôles ===\n";
    $stmt = $pdo->query('SELECT email, role FROM users WHERE email IN ("employee@monmiammiam.com", "gerant@monmiammiam.com")');
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($users as $user) {
        echo "Email: " . $user['email'] . " - Role: " . $user['role'] . "\n";
    }

} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
?>
