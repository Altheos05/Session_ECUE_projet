<?php
require_once __DIR__ . '/../utils/auth.php';

$user = check_session();

// If we reach here, the user is authenticated.
// We can optionally return the user data.
http_response_code(200);
echo json_encode([
    "success" => true,
    "message" => "Session valide.",
    "user" => $user
]);
?>