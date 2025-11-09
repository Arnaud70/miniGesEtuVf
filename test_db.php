<?php
// test_db.php
header('Content-Type: text/plain');

$host = "localhost";
$dbname = "gestion_etudiants";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connexion à la base de données réussie\n";
    
    // Vérifier si la table utilisateurs existe
    $stmt = $conn->query("SHOW TABLES LIKE 'utilisateurs'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Table 'utilisateurs' existe\n";
        
        // Vérifier les utilisateurs
        $stmt = $conn->query("SELECT id, nom, prenom, identifiant, profil FROM utilisateurs");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($users) > 0) {
            echo "✅ Utilisateurs trouvés :\n";
            foreach ($users as $user) {
                echo " - {$user['identifiant']} ({$user['nom']} {$user['prenom']})\n";
            }
        } else {
            echo "❌ Aucun utilisateur trouvé\n";
        }
    } else {
        echo "❌ Table 'utilisateurs' n'existe pas\n";
    }
    
} catch(PDOException $e) {
    echo "❌ Erreur de connexion: " . $e->getMessage() . "\n";
}
?>