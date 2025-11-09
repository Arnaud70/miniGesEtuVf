<?php
// api_filieres.php
header('Content-Type: application/json');
include 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Récupérer toutes les filières ou une filière spécifique
        if(isset($_GET['id'])) {
            $id = $_GET['id'];
            $stmt = $db->prepare("SELECT * FROM filieres WHERE id = ?");
            $stmt->execute([$id]);
            $filiere = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($filiere);
        } else {
            $stmt = $db->query("SELECT * FROM filieres ORDER BY nom");
            $filieres = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($filieres);
        }
        break;

    case 'POST':
        // Ajouter une nouvelle filière
        $data = json_decode(file_get_contents("php://input"), true);
        
        $stmt = $db->prepare("INSERT INTO filieres (nom) VALUES (?)");
        $success = $stmt->execute([$data['nom']]);
        
        echo json_encode(["success" => $success, "id" => $db->lastInsertId()]);
        break;

    case 'PUT':
        // Modifier une filière
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'];
        
        $stmt = $db->prepare("UPDATE filieres SET nom = ? WHERE id = ?");
        $success = $stmt->execute([$data['nom'], $id]);
        
        echo json_encode(["success" => $success]);
        break;

    case 'DELETE':
        // Supprimer une filière
        $id = $_GET['id'];
        
        // Vérifier si la filière est utilisée
        $stmt = $db->prepare("SELECT COUNT(*) FROM etudiants WHERE filiere_id = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        
        if($count > 0) {
            echo json_encode(["success" => false, "message" => "Impossible de supprimer : filière utilisée par des étudiants"]);
        } else {
            $stmt = $db->prepare("DELETE FROM filieres WHERE id = ?");
            $success = $stmt->execute([$id]);
            echo json_encode(["success" => $success]);
        }
        break;
}
?>