<?php
// api_etudiants.php
header('Content-Type: application/json');
include 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Récupérer tous les étudiants ou un étudiant spécifique
        if(isset($_GET['id'])) {
            $id = $_GET['id'];
            $stmt = $db->prepare("
                SELECT e.*, f.nom as filiere_nom 
                FROM etudiants e 
                LEFT JOIN filieres f ON e.filiere_id = f.id 
                WHERE e.id = ?
            ");
            $stmt->execute([$id]);
            $etudiant = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($etudiant);
        } else {
            $stmt = $db->query("
                SELECT e.*, f.nom as filiere_nom 
                FROM etudiants e 
                LEFT JOIN filieres f ON e.filiere_id = f.id 
                ORDER BY e.created_at DESC
            ");
            $etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($etudiants);
        }
        break;

    case 'POST':
        // Ajouter un nouvel étudiant
        $data = json_decode(file_get_contents("php://input"), true);
        
        $query = "INSERT INTO etudiants 
                 (nom, prenom, date_naissance, lieu_naissance, sexe, adresse, ville, pays, telephone, email, parcours, niveau_etudes, filiere_id) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $db->prepare($query);
        $success = $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['date_naissance'],
            $data['lieu_naissance'],
            $data['sexe'],
            $data['adresse'],
            $data['ville'],
            $data['pays'],
            $data['telephone'],
            $data['email'],
            $data['parcours'],
            $data['niveau_etudes'],
            $data['filiere_id']
        ]);
        
        echo json_encode(["success" => $success, "id" => $db->lastInsertId()]);
        break;

    case 'PUT':
        // Modifier un étudiant
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'];
        
        $query = "UPDATE etudiants SET 
                 nom=?, prenom=?, date_naissance=?, lieu_naissance=?, sexe=?, adresse=?, 
                 ville=?, pays=?, telephone=?, email=?, parcours=?, niveau_etudes=?, filiere_id=? 
                 WHERE id=?";
        
        $stmt = $db->prepare($query);
        $success = $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['date_naissance'],
            $data['lieu_naissance'],
            $data['sexe'],
            $data['adresse'],
            $data['ville'],
            $data['pays'],
            $data['telephone'],
            $data['email'],
            $data['parcours'],
            $data['niveau_etudes'],
            $data['filiere_id'],
            $id
        ]);
        
        echo json_encode(["success" => $success]);
        break;

    case 'DELETE':
        // Supprimer un étudiant
        $id = $_GET['id'];
        $stmt = $db->prepare("DELETE FROM etudiants WHERE id = ?");
        $success = $stmt->execute([$id]);
        echo json_encode(["success" => $success]);
        break;
}
?>