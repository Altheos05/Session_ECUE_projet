-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 03 juil. 2025 à 19:59
-- Version du serveur : 9.1.0
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `veille_techno`
--

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

CREATE TABLE `articles` (
  `id_article` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `titre` varchar(255) NOT NULL,
  `resume` text NOT NULL,
  `contenu` text,
  `url` varchar(255) DEFAULT NULL,
  `date_publication` datetime DEFAULT CURRENT_TIMESTAMP,
  `id_domaine` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `articles`
--

INSERT INTO `articles` (`id_article`, `id_utilisateur`, `titre`, `resume`, `contenu`, `url`, `date_publication`, `id_domaine`) VALUES
(1, 1, 'Introduction à la cybersécurité Zero Trust', 'Comprendre les bases du modèle Zero Trust pour sécuriser les réseaux modernes.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat. Aenean faucibus nibh et justo cursus id rutrum lorem imperdiet. ', 'https://cybertrust.io/zero-trust', '2025-07-02 04:16:48', 2),
(2, 2, 'Top 5 des frameworks JavaScript en 2025', 'Vue, React, Svelte... quel framework choisir cette année ?', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat. Aenean faucibus nibh et justo cursus id rutrum lorem imperdiet. ', 'https://devblog.com/frameworks2025', '2025-07-02 04:16:48', 3),
(3, 3, 'Les limites de ChatGPT dans les contextes critiques', 'Retour sur les performances de l’IA dans les environnements à haut risque.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat. Aenean faucibus nibh et justo cursus id rutrum lorem imperdiet. ', 'https://ia-review.com/chatgpt-limites', '2025-07-02 04:16:48', 1),
(4, 4, 'Comprendre les Smart Contracts sur Ethereum', 'Comment fonctionnent les contrats intelligents et pourquoi révolutionnent-ils les services ?', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat. Aenean faucibus nibh et justo cursus id rutrum lorem imperdiet. ', 'https://blockchainhub.org/smart-contracts', '2025-07-02 04:16:48', 4),
(5, 2, 'Docker en entreprise : usages avancés', 'Une exploration des meilleures pratiques de conteneurisation en production.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat. Aenean faucibus nibh et justo cursus id rutrum lorem imperdiet. ', NULL, '2025-07-02 04:16:48', 3);

-- --------------------------------------------------------

--
-- Structure de la table `article_tags`
--

CREATE TABLE `article_tags` (
  `id_article` int NOT NULL,
  `id_tag` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `article_tags`
--

INSERT INTO `article_tags` (`id_article`, `id_tag`) VALUES
(1, 9),
(2, 2),
(2, 7),
(3, 1),
(4, 3),
(4, 4),
(5, 6),
(5, 8);

-- --------------------------------------------------------

--
-- Structure de la table `commentaires`
--

CREATE TABLE `commentaires` (
  `id_commentaire` int NOT NULL,
  `id_article` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `contenu` text NOT NULL,
  `date_commentaire` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `commentaires`
--

INSERT INTO `commentaires` (`id_commentaire`, `id_article`, `id_utilisateur`, `contenu`, `date_commentaire`) VALUES
(1, 1, 3, 'Super article, je ne connaissais pas ce concept !', '2025-07-02 04:16:48'),
(2, 2, 4, 'Je reste sur React perso, mais bon comparatif.', '2025-07-02 04:16:48'),
(3, 3, 1, 'Très utile pour mon mémoire, merci !', '2025-07-02 04:16:48'),
(4, 5, 2, 'On veut un tuto complet sur Docker maintenant !', '2025-07-02 04:16:48');

-- --------------------------------------------------------

--
-- Structure de la table `domaines`
--

CREATE TABLE `domaines` (
  `id_domaine` int NOT NULL,
  `nom_domaine` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `domaines`
--

INSERT INTO `domaines` (`id_domaine`, `nom_domaine`) VALUES
(5, 'Réalité Virtuelle'),
(4, 'Blockchain'),
(3, 'Développement Web'),
(2, 'Cybersécurité'),
(1, 'Intelligence Artificielle');

-- --------------------------------------------------------

--
-- Structure de la table `tags`
--

CREATE TABLE `tags` (
  `id_tag` int NOT NULL,
  `nom_tag` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `tags`
--

INSERT INTO `tags` (`id_tag`, `nom_tag`) VALUES
(7, 'Vue.js'),
(6, 'PHP'),
(5, 'deepfake'),
(4, 'cryptographie'),
(3, 'smart contracts'),
(2, 'frameworks JS'),
(1, 'machine learning'),
(8, 'Docker'),
(9, 'Zero Trust'),
(10, 'Metaverse');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id_utilisateur` int NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `pseudo` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('admin','membre') NOT NULL DEFAULT 'membre'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_utilisateur`, `nom`, `prenom`, `pseudo`, `email`, `mot_de_passe`, `role`) VALUES
(4, 'Traoré', 'Moussa', 'mousstra', 'moussa.traore@mail.com', 'mdp987', 'membre'),
(3, 'Nguyen', 'Linh', 'linhng', 'linh.nguyen@mail.com', 'mdp789', 'membre'),
(2, 'Martin', 'Claire', 'cmartin', 'claire.martin@mail.com', 'mdp456', 'membre'),
(1, 'Dupont', 'Jean', 'jdupont', 'jean.dupont@mail.com', 'mdp123', 'membre'),
(6, 'simpson', 'homer', 'Altheos', 'Kouadiosamuel954@gmail.com', '$2y$10$QLLpQEt9GajxodcgVXgrhO1l1e48.lTgdft8kEmwjh7oGLHT1JED2', 'membre');

-- --------------------------------------------------------

--
-- Structure de la table `votes`
--

CREATE TABLE `votes` (
  `id_utilisateur` int NOT NULL,
  `id_article` int NOT NULL,
  `valeur` enum('up','down') NOT NULL,
  `date_vote` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `votes`
--

INSERT INTO `votes` (`id_utilisateur`, `id_article`, `valeur`, `date_vote`) VALUES
(1, 2, 'up', '2025-07-02 04:16:48'),
(2, 3, 'up', '2025-07-02 04:16:48'),
(3, 1, 'up', '2025-07-02 04:16:48'),
(3, 5, 'down', '2025-07-02 04:16:48'),
(4, 2, 'up', '2025-07-02 04:16:48'),
(6, 1, 'down', '2025-07-03 16:10:11');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id_article`),
  ADD KEY `id_user` (`id_utilisateur`),
  ADD KEY `id_domaine` (`id_domaine`);

--
-- Index pour la table `article_tags`
--
ALTER TABLE `article_tags`
  ADD PRIMARY KEY (`id_article`,`id_tag`),
  ADD KEY `id_tag` (`id_tag`);

--
-- Index pour la table `commentaires`
--
ALTER TABLE `commentaires`
  ADD PRIMARY KEY (`id_commentaire`),
  ADD KEY `id_article` (`id_article`),
  ADD KEY `id_user` (`id_utilisateur`);

--
-- Index pour la table `domaines`
--
ALTER TABLE `domaines`
  ADD PRIMARY KEY (`id_domaine`),
  ADD UNIQUE KEY `nom_domaine` (`nom_domaine`);

--
-- Index pour la table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id_tag`),
  ADD UNIQUE KEY `libelle` (`nom_tag`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `pseudo` (`pseudo`);

--
-- Index pour la table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id_utilisateur`,`id_article`),
  ADD KEY `id_article` (`id_article`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `articles`
--
ALTER TABLE `articles`
  MODIFY `id_article` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `commentaires`
--
ALTER TABLE `commentaires`
  MODIFY `id_commentaire` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `domaines`
--
ALTER TABLE `domaines`
  MODIFY `id_domaine` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `tags`
--
ALTER TABLE `tags`
  MODIFY `id_tag` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_utilisateur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
