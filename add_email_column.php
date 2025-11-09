<?php
// add_email_column.php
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
        echo "✅ Colonne email ajoutée avec succès\n";
        
        // Mettre à jour l'admin avec un email
        $db->exec("UPDATE utilisateurs SET email = 'admin@system.com' WHERE identifiant = 'admin'");
        echo "✅ Email de l'admin mis à jour\n";
    } else {
        echo "✅ La colonne email existe déjà\n";
    }
    
    // Afficher la structure de la table
    echo "\nStructure de la table utilisateurs:\n";
    $stmt = $db->query("DESCRIBE utilisateurs");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($columns as $column) {
        echo "- {$column['Field']} : {$column['Type']}\n";
    }
    
    // Afficher les utilisateurs
    echo "\nUtilisateurs actuels:\n";
    $stmt = $db->query("SELECT id, nom, prenom, identifiant, email FROM utilisateurs");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($users as $user) {
        echo "- {$user['identifiant']} ({$user['email']})\n";
    }
    
} catch(Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
?>