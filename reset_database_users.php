<?php
echo "🔄 Reset complet de la base de données utilisateurs\n\n";

// Configuration de la base de données
$host = 'localhost';
$dbname = 'monmiammiam';
$username = 'postgres';
$password = 'password';

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connexion base de données réussie\n\n";
} catch (PDOException $e) {
    echo "❌ Erreur connexion base de données: " . $e->getMessage() . "\n";
    exit(1);
}

// 1. Supprimer tous les utilisateurs (sauf admin)
echo "1️⃣ Suppression de tous les utilisateurs (sauf admin)...\n";
try {
    $stmt = $pdo->prepare("DELETE FROM users WHERE email != 'admin@monmiammiam.com'");
    $result = $stmt->execute();
    $deleted = $stmt->rowCount();
    echo "✅ $deleted utilisateurs supprimés\n\n";
} catch (PDOException $e) {
    echo "❌ Erreur suppression: " . $e->getMessage() . "\n";
}

// 2. Créer les utilisateurs de base
echo "2️⃣ Création des utilisateurs de base...\n";

$users = [
    [
        'name' => 'Gérant Principal',
        'email' => 'gerant@monmiammiam.com',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'role' => 'gerant',
        'phone' => '+237123456789',
        'loyalty_points' => 0,
        'referral_code' => 'GER123456',
        'email_verified_at' => now()
    ],
    [
        'name' => 'Étudiant Test',
        'email' => 'student@monmiammiam.com',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'role' => 'student',
        'phone' => '+237987654321',
        'loyalty_points' => 0,
        'referral_code' => 'STU123456',
        'email_verified_at' => now()
    ],
    [
        'name' => 'Employé Test',
        'email' => 'employee@monmiammiam.com',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'role' => 'employee',
        'phone' => '+237555666777',
        'loyalty_points' => 0,
        'referral_code' => 'EMP123456',
        'email_verified_at' => now()
    ]
];

foreach ($users as $user) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, role, phone, loyalty_points, referral_code, email_verified_at, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ");

        $result = $stmt->execute([
            $user['name'],
            $user['email'],
            $user['password'],
            $user['role'],
            $user['phone'],
            $user['loyalty_points'],
            $user['referral_code'],
            $user['email_verified_at']
        ]);

        echo "✅ Utilisateur créé: {$user['name']} ({$user['email']}) - Rôle: {$user['role']}\n";
    } catch (PDOException $e) {
        echo "❌ Erreur création {$user['name']}: " . $e->getMessage() . "\n";
    }
}

// 3. Vérification finale
echo "\n3️⃣ Vérification finale...\n";
try {
    $stmt = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at");
    $allUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "✅ Utilisateurs dans la base de données (" . count($allUsers) . "):\n";
    foreach ($allUsers as $user) {
        echo "   - ID: {$user['id']} | {$user['name']} ({$user['email']}) - Rôle: {$user['role']}\n";
    }
} catch (PDOException $e) {
    echo "❌ Erreur vérification: " . $e->getMessage() . "\n";
}

echo "\n🎯 Reset terminé !\n";
echo "✅ Base de données utilisateurs nettoyée\n";
echo "✅ Utilisateurs de base créés\n";
echo "✅ Prêt pour les tests\n";
echo "\n📋 Utilisateurs disponibles:\n";
echo "   👑 Admin: admin@monmiammiam.com / password123\n";
echo "   👨‍💼 Gérant: gerant@monmiammiam.com / password123\n";
echo "   👨‍🎓 Étudiant: student@monmiammiam.com / password123\n";
echo "   👨‍💻 Employé: employee@monmiammiam.com / password123\n";
?>
