<?php
// debug_auth.php
header('Content-Type: text/plain');

include 'config.php';

$database = new Database();
$db = $database->getConnection();

// Simuler les données de connexion
$identifiant = "admin";
$motdepasse = "admin123";

echo "=== DEBUG AUTHENTIFICATION ===\n\n";

// 1. Recherche de l'utilisateur
$stmt = $db->prepare("SELECT * FROM utilisateurs WHERE identifiant = ?");
$stmt->execute([$identifiant]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user) {
    echo "✅ Utilisateur trouvé:\n";
    echo "ID: " . $user['id'] . "\n";
    echo "Nom: " . $user['nom'] . "\n";
    echo "Identifiant: " . $user['identifiant'] . "\n";
    echo "Mot de passe hashé: " . $user['motdepasse'] . "\n";
    echo "Longueur du hash: " . strlen($user['motdepasse']) . " caractères\n\n";
    
    // 2. Vérification du mot de passe
    echo "Vérification du mot de passe...\n";
    echo "Mot de passe testé: 'admin123'\n";
    
    $password_verify = password_verify($motdepasse, $user['motdepasse']);
    
    if($password_verify) {
        echo "✅ password_verify() retourne: VRAI\n";
        echo "✅ Le mot de passe est CORRECT\n\n";
    } else {
        echo "❌ password_verify() retourne: FAUX\n";
        echo "❌ Le mot de passe est INCORRECT\n\n";
        
        // Test de création d'un nouveau hash
        echo "=== TEST DE RECRÉATION DU HASH ===\n";
        $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
        echo "Nouveau hash créé: " . $new_hash . "\n";
        echo "Vérification avec nouveau hash: " . (password_verify('admin123', $new_hash) ? '✅ OK' : '❌ ECHEC') . "\n";
    }
    
} else {
    echo "❌ Utilisateur NON trouvé\n";
}

// 3. Vérifier la méthode de requête
echo "\n=== MÉTHODE DE REQUÊTE ===\n";
echo "Méthode HTTP: " . $_SERVER['REQUEST_METHOD'] . "\n";

// 4. Vérifier les données POST
echo "\n=== DONNÉES POST ===\n";
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = file_get_contents("php://input");
    echo "Données brutes: " . $input . "\n";
    $data = json_decode($input, true);
    echo "Données JSON décodées:\n";
    print_r($data);
} else {
    echo "Aucune donnée POST reçue\n";
}
?>