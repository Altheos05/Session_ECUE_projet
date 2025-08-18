<?php
require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

try {
    $pdo = new PDO(
        'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_NAME'],
        $_ENV['DB_USER'],
        $_ENV['DB_PASS']
    );
    
    // Vérifier si l'utilisateur existe
    $stmt = $pdo->query("SELECT id, email, prenom, nom_famille, mot_de_passe FROM utilisateurs WHERE email = 'admin@ecue.ci'");
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "Utilisateur trouvé:\n";
        echo "ID: " . $user['id'] . "\n";
        echo "Email: " . $user['email'] . "\n";
        echo "Nom: " . $user['prenom'] . " " . $user['nom_famille'] . "\n";
        
        // Vérifier le mot de passe
        if (password_verify('password', $user['mot_de_passe'])) {
            echo "Le mot de passe 'password' est valide\n";
        } else {
            echo "Le mot de passe 'password' n'est PAS valide\n";
            
            // Créer un nouveau hash pour 'password'
            $newHash = password_hash('password', PASSWORD_BCRYPT);
            $updateStmt = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE email = 'admin@ecue.ci'");
            $updateStmt->execute([$newHash]);
            echo "Mot de passe mis à jour avec succès\n";
        }
    } else {
        echo "Utilisateur admin@ecue.ci non trouvé dans la base de données\n";
        
        // Créer l'utilisateur admin
        $hashedPassword = password_hash('password', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (email, mot_de_passe, prenom, nom_famille, telephone, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['admin@ecue.ci', $hashedPassword, 'Admin', 'ECUE', '+22501020304', 'admin']);
        echo "Utilisateur admin créé avec succès\n";
    }
    
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
