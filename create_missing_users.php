<?php
echo "👥 Création des utilisateurs manquants\n\n";

// Configuration base de données
$host = 'localhost';
$port = '5432';
$dbname = 'monmiammiam';
$user = 'postgres';
$password = 'password';

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Créer l'étudiant
    echo "1️⃣ Création de l'étudiant...\n";
    $studentPassword = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("
        INSERT INTO users (name, email, password, role, email_verified_at, created_at, updated_at) 
        VALUES (?, ?, ?, ?, NOW(), NOW(), NOW())
        ON CONFLICT (email) DO NOTHING
    ");
    $stmt->execute(['Étudiant Test', 'student@monmiammiam.com', $studentPassword, 'student']);
    echo "✅ Étudiant créé: student@monmiammiam.com\n";
    
    // Créer l'employé
    echo "2️⃣ Création de l'employé...\n";
    $employeePassword = password_hash('password123', PASSWORD_DEFAULT);
    $stmt->execute(['Employé Test', 'employee@monmiammiam.com', $employeePassword, 'employee']);
    echo "✅ Employé créé: employee@monmiammiam.com\n";
    
    // Vérifier les utilisateurs
    echo "\n3️⃣ Vérification des utilisateurs...\n";
    $stmt = $pdo->query("SELECT email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($users as $user) {
        echo "  - {$user['email']} ({$user['role']}) - {$user['created_at']}\n";
    }
    
    echo "\n✅ Utilisateurs créés avec succès !\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
?>
