<?php
/**
 * Créer des réclamations de test pour vérifier l'affichage dans le dashboard admin
 */

echo "📝 Création de réclamations de test\n";
echo "==================================\n\n";

// Configuration
$baseUrl = 'http://localhost:8000/api';

// Fonction pour faire des requêtes API
function makeRequest($url, $method = 'GET', $data = null, $token = null) {
    $ch = curl_init();

    $headers = [
        'Content-Type: application/json',
        'Accept: application/json'
    ];

    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'data' => json_decode($response, true),
        'http_code' => $httpCode
    ];
}

try {
    // 1. Créer un utilisateur de test
    echo "1️⃣ Création d'un utilisateur de test...\n";
    $userResponse = makeRequest($baseUrl . '/register', 'POST', [
        'name' => 'Étudiant Test',
        'email' => 'etudiant.test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'phone' => '+237123456789'
    ]);

    if ($userResponse['http_code'] !== 201) {
        echo "⚠️ Utilisateur peut déjà exister ou erreur: " . ($userResponse['data']['message'] ?? 'Inconnue') . "\n";
    } else {
        echo "✅ Utilisateur créé avec succès\n";
    }

    // 2. Connexion de l'utilisateur
    echo "\n2️⃣ Connexion de l'utilisateur...\n";
    $loginResponse = makeRequest($baseUrl . '/login', 'POST', [
        'email' => 'etudiant.test@example.com',
        'password' => 'password123'
    ]);

    if ($loginResponse['http_code'] !== 200) {
        throw new Exception("Erreur de connexion utilisateur: " . ($loginResponse['data']['message'] ?? 'Inconnue'));
    }

    $userToken = $loginResponse['data']['token'];
    echo "✅ Utilisateur connecté avec succès\n";

    // 3. Créer plusieurs réclamations de test
    echo "\n3️⃣ Création de réclamations de test...\n";

    $complaints = [
        [
            'subject' => 'Problème avec ma commande',
            'message' => 'Bonjour, j\'ai commandé un plat il y a 2 heures et je ne l\'ai toujours pas reçu. Pouvez-vous vérifier s\'il vous plaît ?'
        ],
        [
            'subject' => 'Qualité de la nourriture',
            'message' => 'Le plat que j\'ai reçu était froid et pas très bon. Je suis déçu de la qualité.'
        ],
        [
            'subject' => 'Service client',
            'message' => 'J\'ai essayé de contacter le service client plusieurs fois mais personne ne répond. C\'est frustrant.'
        ],
        [
            'subject' => 'Problème de paiement',
            'message' => 'J\'ai été débité deux fois pour la même commande. Pouvez-vous rembourser l\'un des paiements ?'
        ],
        [
            'subject' => 'Suggestion d\'amélioration',
            'message' => 'Bonjour, j\'aimerais suggérer d\'ajouter plus d\'options végétariennes au menu. Merci !'
        ]
    ];

    $createdComplaints = 0;
    foreach ($complaints as $index => $complaint) {
        $response = makeRequest($baseUrl . '/complaints', 'POST', $complaint, $userToken);

        if ($response['http_code'] === 201) {
            echo "✅ Réclamation " . ($index + 1) . " créée: " . $complaint['subject'] . "\n";
            $createdComplaints++;
        } else {
            echo "❌ Erreur réclamation " . ($index + 1) . ": " . ($response['data']['message'] ?? 'Inconnue') . "\n";
        }

        // Petite pause entre les créations
        sleep(1);
    }

    echo "\n📊 Résumé:\n";
    echo "==========\n";
    echo "Réclamations créées: $createdComplaints/" . count($complaints) . "\n";

    if ($createdComplaints > 0) {
        echo "\n🎯 Maintenant vous pouvez:\n";
        echo "1. Ouvrir le dashboard admin dans votre navigateur\n";
        echo "2. Aller dans l'onglet 'Réclamations'\n";
        echo "3. Voir les réclamations s'afficher correctement\n";
        echo "4. Tester les boutons de réponse et de résolution\n";
    }

} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
?>
