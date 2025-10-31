<?php
/**
 * Script pour corriger les rôles des gérants créés par l'admin
 * Vérifie et corrige les rôles dans la base de données
 */

// Configuration de la base de données
$host = 'localhost';
$dbname = 'mon_miam_miam';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "🔍 Vérification et Correction des Rôles Gérant\n";
    echo "=" . str_repeat("=", 50) . "\n\n";

    // 1. Lister tous les utilisateurs avec le rôle 'gerant'
    echo "📋 1. Gérants existants:\n";
    echo "-" . str_repeat("-", 40) . "\n";

    $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE role = 'gerant' ORDER BY created_at DESC");
    $stmt->execute();
    $gerants = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($gerants as $gerant) {
        echo "✅ ID: {$gerant['id']} | {$gerant['name']} | {$gerant['email']} | {$gerant['role']}\n";
    }

    // 2. Vérifier les utilisateurs créés par l'admin qui devraient être gérants
    echo "\n🔍 2. Utilisateurs créés par l'admin (dernières 24h):\n";
    echo "-" . str_repeat("-", 40) . "\n";

    $stmt = $pdo->prepare("
        SELECT id, name, email, role, created_at
        FROM users
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
        AND (name LIKE '%Gérant%' OR name LIKE '%Gerant%' OR email LIKE '%gerant%')
        ORDER BY created_at DESC
    ");
    $stmt->execute();
    $recentUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($recentUsers as $user) {
        $status = $user['role'] === 'gerant' ? '✅' : '❌';
        echo "$status ID: {$user['id']} | {$user['name']} | {$user['email']} | {$user['role']} | {$user['created_at']}\n";
    }

    // 3. Corriger les rôles si nécessaire
    echo "\n🔧 3. Correction des rôles:\n";
    echo "-" . str_repeat("-", 40) . "\n";

    $corrections = 0;
    foreach ($recentUsers as $user) {
        if ($user['role'] !== 'gerant' &&
            (strpos(strtolower($user['name']), 'gérant') !== false ||
             strpos(strtolower($user['name']), 'gerant') !== false ||
             strpos(strtolower($user['email']), 'gerant') !== false)) {

            $stmt = $pdo->prepare("UPDATE users SET role = 'gerant' WHERE id = ?");
            $stmt->execute([$user['id']]);

            echo "✅ Corrigé: {$user['name']} ({$user['email']}) -> gerant\n";
            $corrections++;
        }
    }

    if ($corrections === 0) {
        echo "✅ Aucune correction nécessaire\n";
    }

    // 4. Vérification finale
    echo "\n📊 4. Vérification finale:\n";
    echo "-" . str_repeat("-", 40) . "\n";

    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM users WHERE role = 'gerant'");
    $stmt->execute();
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    echo "✅ Total gérants dans la base: $total\n";

    // 5. Test de connexion pour un gérant
    echo "\n🧪 5. Test de connexion:\n";
    echo "-" . str_repeat("-", 40) . "\n";

    if (!empty($gerants)) {
        $testGerant = $gerants[0];
        echo "Test de connexion pour: {$testGerant['name']} ({$testGerant['email']})\n";

        // Test via API
        $loginData = [
            'email' => $testGerant['email'],
            'password' => 'password123'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/login');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($loginData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $data = json_decode($response, true);
            echo "✅ Connexion réussie\n";
            echo "   Rôle: {$data['user']['role']}\n";
            echo "   Token: " . substr($data['token'], 0, 20) . "...\n";
        } else {
            echo "❌ Échec de connexion (Code: $httpCode)\n";
        }
    }

    echo "\n🎯 Script terminé!\n";

} catch (PDOException $e) {
    echo "❌ Erreur de base de données: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
?>
