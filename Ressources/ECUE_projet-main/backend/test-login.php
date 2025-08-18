<?php
// Test direct du login

// Simuler une requête POST
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['HTTP_CONTENT_TYPE'] = 'application/json';

// Données de login
$loginData = json_encode([
    'email' => 'admin@ecue.ci',
    'password' => 'password'
]);

// Simuler le body de la requête
$tempInput = fopen('php://temp', 'w+');
fwrite($tempInput, $loginData);
rewind($tempInput);
stream_wrapper_unregister("php");
stream_wrapper_register("php", "MockPhpStream");
MockPhpStream::$tempInput = $tempInput;

// Inclure les fichiers nécessaires
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/Controllers/AuthController.php';

// Test
echo "Test de login avec admin@ecue.ci / password\n";
echo "Données envoyées: $loginData\n\n";

// Créer une instance du controller et appeler login
$controller = new \App\Controllers\AuthController();
ob_start();
$controller->login();
$output = ob_get_clean();

echo "Réponse:\n$output\n";

// Nettoyage
fclose($tempInput);

// Classe pour simuler php://input
class MockPhpStream {
    public static $tempInput;
    private $position = 0;
    
    public function stream_open($path, $mode, $options, &$opened_path) {
        return true;
    }
    
    public function stream_read($count) {
        return fread(self::$tempInput, $count);
    }
    
    public function stream_eof() {
        return feof(self::$tempInput);
    }
    
    public function stream_stat() {
        return fstat(self::$tempInput);
    }
}
