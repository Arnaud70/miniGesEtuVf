<?php
// update_emails.php
header('Content-Type: text/plain');
include 'config.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Vérifier si la colonne email existe
    $checkColumn = $db->query("SHOW COLUMNS FROM utilisateurs LIKE 'email'");
    if($checkColumn->rowCount() == 0) {
        echo "Ajout de la colonne email...\n";
        $db->exec("ALTER TABLE utilisateurs ADD COLUMN email VARCHAR(100) NULL AFTER identifiant");
        echo "✅ Colonne email ajoutée\n";
    }
    
    // Mettre à jour les emails des utilisateurs existants
    $users = [
        ['admin', 'admin@gestetudiants.com'],
        // Ajoutez d'autres utilisateurs si nécessaire
    ];
    
    foreach($users as $user) {
        $stmt = $db->prepare("UPDATE utilisateurs SET email = ? WHERE identifiant = ?");
        $stmt->execute([$user[1], $user[0]]);
        echo "✅ Email mis à jour pour {$user[0]}: {$user[1]}\n";
    }
    
    // Afficher les utilisateurs
    echo "\nUtilisateurs actuels:\n";
    $stmt = $db->query("SELECT id, nom, prenom, identifiant, email FROM utilisateurs");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($users as $user) {
        echo "- {$user['identifiant']} : {$user['email']}\n";
    }
    
} catch(Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
?>