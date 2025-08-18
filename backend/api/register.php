<?php
require_once '../config/database.php';
require_once '../config/cors.php';

header("Content-Type: application/json; charset=UTF-8");

$database = new Database();
$conn = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    if (!empty($data->nom) && !empty($data->prenom) && !empty($data->email) && !empty($data->mot_de_passe)) {
        $nom = $data->nom;
        $prenom = $data->prenom;
        $email = $data->email;
        $mot_de_passe = $data->mot_de_passe;

        // Vérifier si l'utilisateur existe déjà
        $query = "SELECT id_utilisateur FROM utilisateurs WHERE email = :email";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            http_response_code(409);
            echo json_encode(array("success" => false, "message" => "L'adresse e-mail est déjà utilisée."));
            exit();
        }

        $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        $query = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (:nom, :prenom, :email, :mot_de_passe, 'citoyen')";
        $stmt = $conn->prepare($query);

        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':prenom', $prenom);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':mot_de_passe', $hashed_password);

        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(array("success" => true, "message" => "Inscription réussie."));
        } else {
            http_response_code(500);
            echo json_encode(array("success" => false, "message" => "Erreur lors de l'inscription."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "Veuillez fournir toutes les informations requises."));
    }
} else {
    http_response_code(405);
    echo json_encode(array("success" => false, "message" => "Méthode non autorisée."));
}
?>