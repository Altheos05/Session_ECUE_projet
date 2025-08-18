<?php
/**
 * Script pour réinitialiser tous les mots de passe des utilisateurs à "password"
 */

require_once __DIR__ . '/../vendor/autoload.php';

// Charger les variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

try {
    // Connexion à la base de données
    $host = $_ENV['DB_HOST'] ?? 'localhost';
    $port = $_ENV['DB_PORT'] ?? '3306';
    $dbname = $_ENV['DB_NAME'];
    $username = $_ENV['DB_USER'];
    $password = $_ENV['DB_PASS'];
    
    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "Connexion à la base de données réussie.\n";
    
    // Hacher le mot de passe "password"
    $hashedPassword = password_hash('password', PASSWORD_BCRYPT);
    
    // Mettre à jour tous les utilisateurs
    $stmt = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ?");
    $stmt->execute([$hashedPassword]);
    
    $rowCount = $stmt->rowCount();
    echo "Mise à jour réussie : {$rowCount} utilisateur(s) modifié(s).\n";
    echo "Tous les utilisateurs ont maintenant le mot de passe : password\n";
    
    // Afficher la liste des utilisateurs mis à jour
    echo "\nListe des utilisateurs :\n";
    echo str_repeat("-", 80) . "\n";
    
    $stmt = $pdo->query("SELECT id, email, prenom, nom_famille, role FROM utilisateurs ORDER BY id");
    $users = $stmt->fetchAll();
    
    foreach ($users as $user) {
        echo sprintf(
            "ID: %d | Email: %-30s | Nom: %s %s | Rôle: %s\n",
            $user['id'],
            $user['email'],
            $user['prenom'],
            $user['nom_famille'],
            $user['role']
        );
    }
    
    echo str_repeat("-", 80) . "\n";
    echo "\nTous ces utilisateurs peuvent maintenant se connecter avec le mot de passe : password\n";
    
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    exit(1);
}
