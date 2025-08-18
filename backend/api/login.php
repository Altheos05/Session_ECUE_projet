<?php
require_once '../config/database.php';
require_once '../utils/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json; charset=UTF-8");

$database = new Database();
$conn = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Méthode non autorisée."]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));

if (empty($data->email) || empty($data->mot_de_passe)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Veuillez fournir une adresse e-mail et un mot de passe."]);
    exit();
}

$email = $data->email;
$mot_de_passe = $data->mot_de_passe;

$query = "SELECT id_utilisateur, nom, prenom, email, mot_de_passe, role FROM utilisateurs WHERE email = :email";
$stmt = $conn->prepare($query);
$stmt->bindParam(':email', $email);
$stmt->execute();

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    echo json_encode(["success" => false, "message" => "Utilisateur non trouvé."]);
    exit();
}

$row = $stmt->fetch(PDO::FETCH_ASSOC);
$id_utilisateur = $row['id_utilisateur'];
$nom = $row['nom'];
$prenom = $row['prenom'];
$hashed_password = $row['mot_de_passe'];
$role = $row['role'];

if (!password_verify($mot_de_passe, $hashed_password)) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Mot de passe incorrect."]);
    exit();
}

$_SESSION['user_id'] = $id_utilisateur;
$_SESSION['user_nom'] = $nom;
$_SESSION['user_prenom'] = $prenom;
$_SESSION['user_email'] = $email;
$_SESSION['user_role'] = $role;

http_response_code(200);
echo json_encode([
    "success" => true,
    "message" => "Connexion réussie.",
    "user" => [
        "id" => $id_utilisateur,
        "nom" => $nom,
        "prenom" => $prenom,
        "email" => $email,
        "role" => $role
    ]
]);
?>