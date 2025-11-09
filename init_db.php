<?php
// init_db.php
header('Content-Type: application/json');

$host = "localhost";
$username = "root";
$password = "";

try {
    // Connexion sans sélection de base
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Créer la base de données si elle n'existe pas
    $sql = "CREATE DATABASE IF NOT EXISTS gestion_etudiants CHARACTER SET utf8 COLLATE utf8_general_ci";
    $conn->exec($sql);
    
    // Sélectionner la base
    $conn->exec("USE gestion_etudiants");
    
    // Table des filières
    $sql = "CREATE TABLE IF NOT EXISTS filieres (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    
    // Table des étudiants
    $sql = "CREATE TABLE IF NOT EXISTS etudiants (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(50) NOT NULL,
        prenom VARCHAR(50) NOT NULL,
        date_naissance DATE NOT NULL,
        lieu_naissance VARCHAR(100) NOT NULL,
        sexe ENUM('M', 'F') NOT NULL,
        adresse TEXT NOT NULL,
        ville VARCHAR(50) NOT NULL,
        pays VARCHAR(50) NOT NULL,
        telephone VARCHAR(20) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        parcours VARCHAR(50),
        niveau_etudes VARCHAR(50),
        filiere_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (filiere_id) REFERENCES filieres(id) ON DELETE CASCADE
    )";
    $conn->exec($sql);
    
    // Table des utilisateurs
    $sql = "CREATE TABLE IF NOT EXISTS utilisateurs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(50) NOT NULL,
        prenom VARCHAR(50) NOT NULL,
        identifiant VARCHAR(50) NOT NULL UNIQUE,
        motdepasse VARCHAR(255) NOT NULL,
        profil ENUM('administrateur', 'invite') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    
    // Vérifier si l'administrateur existe déjà
    $stmt = $conn->prepare("SELECT COUNT(*) FROM utilisateurs WHERE identifiant = 'admin'");
    $stmt->execute();
    $adminExists = $stmt->fetchColumn();
    
    if (!$adminExists) {
        // Insérer l'administrateur par défaut
        $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO utilisateurs (nom, prenom, identifiant, motdepasse, profil) 
                VALUES ('Admin', 'System', 'admin', ?, 'administrateur')";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$passwordHash]);
    }
    
    // Insérer des filières d'exemple si la table est vide
    $stmt = $conn->prepare("SELECT COUNT(*) FROM filieres");
    $stmt->execute();
    $filieresCount = $stmt->fetchColumn();
    
    if ($filieresCount == 0) {
        $filieres = ['Informatique', 'Gestion', 'Marketing', 'Communication'];
        $stmt = $conn->prepare("INSERT INTO filieres (nom) VALUES (?)");
        foreach ($filieres as $filiere) {
            $stmt->execute([$filiere]);
        }
    }
    
    echo json_encode(["success" => true, "message" => "Base de données initialisée avec succès"]);
    
} catch(PDOException $e) {
    echo json_encode(["success" => false, "message" => "Erreur: " . $e->getMessage()]);
}
?>