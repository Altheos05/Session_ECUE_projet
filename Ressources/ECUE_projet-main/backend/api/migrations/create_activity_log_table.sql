-- Création de la table activity_log pour l'historique des activités
CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_prenom VARCHAR(100) NOT NULL,
    user_nom VARCHAR(100) NOT NULL,
    user_role VARCHAR(50) NOT NULL,
    action_type VARCHAR(50) NOT NULL, -- CREATE, UPDATE, DELETE, STATUS_CHANGE, LOGIN, LOGOUT
    entity_type VARCHAR(50) NOT NULL, -- user, organisme, demande, document, evaluation
    entity_id INT,
    entity_name VARCHAR(255),
    description TEXT NOT NULL,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_action_type (action_type),
    INDEX idx_entity_type (entity_type),
    INDEX idx_created_at (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Quelques exemples de données pour tester
INSERT INTO activity_log (user_id, user_prenom, user_nom, user_role, action_type, entity_type, entity_id, entity_name, description) VALUES
(1, 'Admin', 'System', 'admin', 'CREATE', 'user', 2, 'Jean Dupont', 'Création d\'un nouvel utilisateur : Jean Dupont (demandeur)'),
(1, 'Admin', 'System', 'admin', 'UPDATE', 'organisme', 1, 'Ministère de l\'Économie', 'Modification de l\'organisme : changement du type de "ministere" à "agence"'),
(2, 'Jean', 'Dupont', 'demandeur', 'CREATE', 'demande', 1, 'Projet Innovation 2024', 'Nouvelle demande de subvention créée : Projet Innovation 2024 (500000 FCFA)'),
(3, 'Marie', 'Martin', 'instructeur', 'STATUS_CHANGE', 'demande', 1, 'Projet Innovation 2024', 'Changement de statut : de "déposé" à "en_instruction"');
