<?php
// fix_remember_me.php
header('Content-Type: text/plain');

include 'config.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Vérifier si la colonne existe
    $checkColumn = $db->query("SHOW COLUMNS FROM utilisateurs LIKE 'remember_token'");
    
    if($checkColumn->rowCount() == 0) {
        echo "Ajout de la colonne remember_token...\n";
        $db->exec("ALTER TABLE utilisateurs ADD COLUMN remember_token VARCHAR(64) NULL");
        echo "✅ Colonne remember_token ajoutée avec succès\n";
    } else {
        echo "✅ La colonne remember_token existe déjà\n";
    }
    
    // Afficher la structure de la table
    echo "\nStructure de la table utilisateurs:\n";
    $stmt = $db->query("DESCRIBE utilisateurs");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($columns as $column) {
        echo "- {$column['Field']} : {$column['Type']}\n";
    }
    
} catch(Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
?>