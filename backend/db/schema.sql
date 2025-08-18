-- =================================================================
-- Table des utilisateurs
-- Ajout des champs d'audit.
-- =================================================================
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('auteur', 'evaluateur', 'editeur', 'admin') DEFAULT 'auteur',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);


-- =================================================================
-- Table des domaines/catégories scientifiques
-- Ajout des champs d'audit.
-- =================================================================
CREATE TABLE IF NOT EXISTS domaines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL,
    FOREIGN KEY (created_by) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES utilisateurs(id) ON DELETE SET NULL
);


-- =================================================================
-- Table des volumes de la revue
-- Ajout des champs d'audit.
-- =================================================================
CREATE TABLE IF NOT EXISTS volumes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    image_path VARCHAR(255) NULL, -- Chemin vers l'image de couverture
    date_publication DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL,
    FOREIGN KEY (created_by) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES utilisateurs(id) ON DELETE SET NULL
);


-- =================================================================
-- Table des articles
-- Ajout des champs d'audit. `auteur_id` sert de `created_by`.
-- =================================================================
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    resume TEXT,
    auteur_id INT NOT NULL, -- Sert de "created_by"
    volume_id INT NULL,
    pdf_path VARCHAR(255) NOT NULL,
    nom_fichier_original VARCHAR(255),
    doi VARCHAR(255) NULL UNIQUE,
    statut ENUM('soumis', 'en_evaluation', 'accepte', 'rejete', 'publie') DEFAULT 'soumis',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Sert de "created_at"
    validated_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (updated_by) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    FOREIGN KEY (volume_id) REFERENCES volumes(id)
);


-- =================================================================
-- Table de liaison Article <-> Domaine (Many-to-Many)
-- Ajout de la traçabilité de la liaison.
-- =================================================================
CREATE TABLE IF NOT EXISTS article_domaine (
    article_id INT NOT NULL,
    domaine_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NULL,
    PRIMARY KEY (article_id, domaine_id),
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (domaine_id) REFERENCES domaines(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES utilisateurs(id) ON DELETE SET NULL
);


-- =================================================================
-- Table des évaluations
-- Ajout des champs d'audit. `evaluateur_id` sert de `created_by`.
-- =================================================================
CREATE TABLE IF NOT EXISTS evaluations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    evaluateur_id INT NOT NULL, -- Sert de "created_by"
    decision ENUM('accepte_avec_revisions_mineures', 'accepte_avec_revisions_majeures', 'rejete') NOT NULL,
    commentaire TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (article_id) REFERENCES articles(id),
    FOREIGN KEY (evaluateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (updated_by) REFERENCES utilisateurs(id) ON DELETE SET NULL
);


-- =================================================================
-- Table des annotations sur les PDF
-- Ajout des champs d'audit. `evaluateur_id` sert de `created_by`.
-- =================================================================
CREATE TABLE IF NOT EXISTS annotations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    evaluateur_id INT NOT NULL, -- Sert de "created_by"
    contenu TEXT NOT NULL,
    page_number INT,
    position_x FLOAT NULL,
    position_y FLOAT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (article_id) REFERENCES articles(id),
    FOREIGN KEY (evaluateur_id) REFERENCES utilisateurs(id)
);



-- =================================================================
-- Table pour la messagerie interne
-- Les messages sont immuables, donc pas de champs "update".
-- =================================================================
CREATE TABLE IF NOT EXISTS messagerie_interne (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    expediteur_id INT NOT NULL,
    destinataire_id INT NOT NULL,
    message TEXT NOT NULL,
    lu_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id),
    FOREIGN KEY (expediteur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (destinataire_id) REFERENCES utilisateurs(id)
);
-- Index pour récupérer rapidement les messages




-- =================================================================
-- Table pour le contenu éditable du site
-- Ajout des champs d'audit.
-- =================================================================
CREATE TABLE IF NOT EXISTS contenu_site (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cle_contenu VARCHAR(100) NOT NULL UNIQUE,
    valeur_contenu TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL,
    FOREIGN KEY (created_by) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES utilisateurs(id) ON DELETE SET NULL
);

-- =================================================================
-- Table des logs
-- Inchangée, elle sert déjà à l'audit.
-- =================================================================
CREATE TABLE IF NOT EXISTS logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    target_type VARCHAR(50) NULL,
    target_id INT NULL,
    metadata TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES utilisateurs(id)
);
