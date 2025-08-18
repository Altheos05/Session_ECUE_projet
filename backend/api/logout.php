<?php
require_once '../utils/auth.php';

check_session();

header("Content-Type: application/json; charset=UTF-8");

session_unset();
session_destroy();

http_response_code(200);
echo json_encode(array("success" => true, "message" => "Déconnexion réussie."));
?>