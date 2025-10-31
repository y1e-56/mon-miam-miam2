<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=mon_miam_miam', 'root', '');
    $stmt = $pdo->query('DESCRIBE users');
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "=== Structure de la table users ===\n";
    foreach($columns as $column) {
        echo $column['Field'] . " - " . $column['Type'] . " - " . $column['Null'] . " - " . $column['Key'] . "\n";
    }

} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
?>
