-- ##############################################################
-- Script: seed_simulation.sql
-- Objectif : Insérer un jeu de données conséquent pour tester
--            les tableaux de bord/statistiques de la plateforme.
--            Ce script suppose que la base et le schéma (schema.sql)
--            ont déjà été exécutés et que les tables sont vides ou
--            contiennent uniquement les données d'exemple fournies.
-- ##############################################################

USE `ecue_projet`;

-- Supprimer les données existantes pour une simulation propre
DELETE FROM `pieces_jointes`;
DELETE FROM `demande_versions`;
DELETE FROM `demande_historique`;
DELETE FROM `demandes_changement_role`;
DELETE FROM `demandes`;
DELETE FROM `notifications`;
DELETE FROM `enveloppes_budgetaires`;
-- DELETE FROM `regle_conditions`;
-- DELETE FROM `regles`;
DELETE FROM `utilisateurs`;
DELETE FROM `organismes`;

-- Réinitialiser les auto-increment
ALTER TABLE `organismes` AUTO_INCREMENT = 1;
ALTER TABLE `utilisateurs` AUTO_INCREMENT = 1;
ALTER TABLE `demandes` AUTO_INCREMENT = 1;

-- ===============================
-- 1. Ministères et organismes ivoiriens
-- ===============================
INSERT INTO `organismes` (`nom`, `type`) VALUES
-- Ministères
('Ministère de la Santé, de l\'Hygiène Publique et de la Couverture Maladie Universelle', 'ministère'),
('Ministère de l\'Education Nationale et de l\'Alphabétisation', 'ministère'),
('Ministère de l\'Enseignement Supérieur et de la Recherche Scientifique', 'ministère'),
('Ministère de l\'Agriculture et du Développement Rural', 'ministère'),
('Ministère des Ressources Animales et Halieutiques', 'ministère'),
('Ministère des Eaux et Forêts', 'ministère'),
('Ministère de l\'Environnement et du Développement Durable', 'ministère'),
('Ministère des Mines, du Pétrole et de l\'Energie', 'ministère'),
('Ministère des Transports', 'ministère'),
('Ministère de l\'Equipement et de l\'Entretien Routier', 'ministère'),
('Ministère de la Construction, du Logement et de l\'Urbanisme', 'ministère'),
('Ministère de l\'Industrie et de la Promotion du Secteur Privé', 'ministère'),
('Ministère du Commerce et de l\'Industrie', 'ministère'),
('Ministère de l\'Artisanat et de la Promotion des Petites et Moyennes Entreprises', 'ministère'),
('Ministère du Tourisme et des Loisirs', 'ministère'),
('Ministère de la Culture et de la Francophonie', 'ministère'),
('Ministère de la Jeunesse et des Sports', 'ministère'),
('Ministère de la Femme, de la Famille et de l\'Enfant', 'ministère'),
('Ministère de l\'Emploi et de la Protection Sociale', 'ministère'),
('Ministère de la Fonction Publique et de la Modernisation de l\'Administration', 'ministère'),
('Ministère de l\'Intérieur et de la Sécurité', 'ministère'),
('Ministère de la Défense', 'ministère'),
('Ministère de la Justice et des Droits de l\'Homme', 'ministère'),
('Ministère des Affaires Etrangères', 'ministère'),
('Ministère de l\'Intégration Africaine et des Ivoiriens de l\'Extérieur', 'ministère'),
('Ministère du Plan et du Développement', 'ministère'),
('Ministère du Budget et du Portefeuille de l\'Etat', 'ministère'),
('Ministère de la Communication et des Médias', 'ministère'),
('Ministère de la Réconciliation Nationale et de la Cohésion Sociale', 'ministère'),
('Ministère des Droits de l\'Homme et des Libertés Publiques', 'ministère'),

-- Organisations et Entreprises publiques connues en Côte d\'Ivoire
('Caisse Nationale de Prévoyance Sociale (CNPS)', 'organisation'),
('Compagnie Ivoirienne d\'Electricité (CIE)', 'organisation'),
('Société de Distribution d\'Eau de Côte d\'Ivoire (SODECI)', 'organisation'),
('Port Autonome d\'Abidjan (PAA)', 'organisation'),
('Agence Nationale de l\'Environnement (ANDE)', 'agence'),
('Agence Nationale de la Formation Professionnelle (AGEFOP)', 'agence'),
('Institut National de la Statistique (INS)', 'organisation'),
('Chambre de Commerce et d\'Industrie de Côte d\'Ivoire (CCI-CI)', 'organisation'),
('Conseil du Café-Cacao', 'organisation'),
('Office National de la Population (ONP)', 'organisation'),
('Agence Ivoirienne de Développement Rural (ANADER)', 'agence'),
('Centre National de Recherche Agronomique (CNRA)', 'organisation'),
('Université Félix Houphouët-Boigny', 'organisation'),
('Université Alassane Ouattara', 'organisation'),
('Institut National Polytechnique Félix Houphouët-Boigny (INPHB)', 'organisation'),
('CHU de Cocody', 'organisation'),
('CHU de Treichville', 'organisation'),
('CHU de Bouaké', 'organisation'),

-- Collectivités territoriales
('District Autonome d\'Abidjan', 'collectivité'),
('District Autonome de Yamoussoukro', 'collectivité'),
('Conseil Régional du Sassandra-Marahoué', 'collectivité'),
('Conseil Régional des Montagnes', 'collectivité'),
('Conseil Régional du Gbôklé', 'collectivité'),
('Conseil Régional du Haut-Sassandra', 'collectivité'),
('Conseil Régional de la Marahoué', 'collectivité'),
('Conseil Régional du Tonkpi', 'collectivité'),
('Conseil Régional du Cavally', 'collectivité'),
('Conseil Régional du Guémon', 'collectivité'),
('Conseil Régional du Worodougou', 'collectivité'),
('Conseil Régional du Bafing', 'collectivité'),
('Conseil Régional du Kabadougou', 'collectivité'),
('Conseil Régional du Denguélé', 'collectivité'),
('Conseil Régional du Folon', 'collectivité'),
('Conseil Régional du Tchologo', 'collectivité'),
('Conseil Régional de la Bagoué', 'collectivité'),
('Conseil Régional du Poro', 'collectivité'),
('Conseil Régional de l\'Hambol', 'collectivité'),
('Conseil Régional du Béré', 'collectivité'),
('Conseil Régional du Bounkani', 'collectivité'),
('Conseil Régional du Gontougo', 'collectivité'),
('Conseil Régional de l\'Indénié-Djuablin', 'collectivité'),
('Conseil Régional du Moronou', 'collectivité'),
('Conseil Régional du Sud-Comoé', 'collectivité'),
('Conseil Régional de l\'Agnéby-Tiassa', 'collectivité'),
('Conseil Régional des Grands-Ponts', 'collectivité'),
('Conseil Régional de la Mé', 'collectivité'),
('Conseil Régional du Lôh-Djiboua', 'collectivité'),
('Conseil Régional du Nawa', 'collectivité'),
('Conseil Régional du San-Pédro', 'collectivité');

-- ===============================
-- 2. Utilisateurs administrateur par défaut
-- ===============================
INSERT INTO `utilisateurs` (`organisme_id`, `prenom`, `nom_famille`, `email`, `mot_de_passe`, `telephone`, `role`) VALUES
(1, 'Administrateur', 'Système', 'admin@subventions.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 02 03 04 05', 'admin');

-- ===============================
-- 3. Utilisateurs des ministères et organismes (200+ utilisateurs)
-- ===============================
INSERT INTO `utilisateurs` (`organisme_id`, `prenom`, `nom_famille`, `email`, `mot_de_passe`, `telephone`, `role`) VALUES
-- ===============================
-- 4. Utilisateur Administrateur
-- ===============================
(1, 'Admin', 'ECUE', 'admin@ecue.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 02 03 04 05', 'admin'),

-- Ministère de la Santé
(1, 'Kouadio', 'Sangaré', 'kouadio.sangare@sante.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 12 34 56 78', 'instructeur'),
(1, 'Awa', 'Koné', 'awa.kone@sante.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 98 76 54 32', 'demandeur'),
(1, 'Mamadou', 'Traoré', 'mamadou.traore@sante.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 23 45 67 89', 'commission'),

-- Ministère de l'Education
(2, 'Fatou', 'Diabaté', 'fatou.diabate@education.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 11 22 33 44', 'instructeur'),
(2, 'Yacine', 'Ouattara', 'yacine.ouattara@education.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 55 66 77 88', 'demandeur'),
(2, 'Brahima', 'Coulibaly', 'brahima.coulibaly@education.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 99 88 77 66', 'demandeur'),

-- Ministère de l'Enseignement Supérieur
(3, 'Adjoua', 'Yao', 'adjoua.yao@mesrs.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 44 55 66 77', 'instructeur'),
(3, 'Seydou', 'Bamba', 'seydou.bamba@mesrs.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 33 22 11 00', 'demandeur'),

-- Ministère de l'Agriculture
(4, 'Aminata', 'Touré', 'aminata.toure@agriculture.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 88 99 00 11', 'instructeur'),
(4, 'Ibrahim', 'Doumbia', 'ibrahim.doumbia@agriculture.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 22 33 44 55', 'demandeur'),
(4, 'Mariam', 'Konaté', 'mariam.konate@agriculture.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 66 77 88 99', 'demandeur'),

-- Ministère des Ressources Animales
(5, 'Souleymane', 'Cissé', 'souleymane.cisse@mirah.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 55 44 33 22', 'instructeur'),
(5, 'Aïcha', 'Kanté', 'aicha.kante@mirah.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 11 00 99 88', 'demandeur'),

-- Ministère des Eaux et Forêts
(6, 'Bakary', 'Fofana', 'bakary.fofana@eauxforets.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 00 11 22 33', 'instructeur'),
(6, 'Hawa', 'Diallo', 'hawa.diallo@eauxforets.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 77 66 55 44', 'demandeur'),

-- Ministère de l'Environnement
(7, 'Abou', 'Sylla', 'abou.sylla@environnement.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 22 11 00 99', 'instructeur'),
(7, 'Kadiatou', 'Camara', 'kadiatou.camara@environnement.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 88 77 66 55', 'demandeur'),

-- Ministère des Mines et Energie
(8, 'Moussa', 'Dembélé', 'moussa.dembele@mines.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 33 44 55 66', 'instructeur'),
(8, 'Salimata', 'Keita', 'salimata.keita@mines.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 99 00 11 22', 'demandeur'),

-- Ministère des Transports
(9, 'Lassana', 'Ouédraogo', 'lassana.ouedraogo@transports.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 66 55 44 33', 'instructeur'),
(9, 'Nana', 'Sawadogo', 'nana.sawadogo@transports.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 00 99 88 77', 'demandeur'),

-- Ministère de l'Equipement Routier
(10, 'Drissa', 'Koné', 'drissa.kone@equipement.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 11 00 99 88', 'instructeur'),
(10, 'Assétou', 'Traoré', 'assetou.traore@equipement.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 44 33 22 11', 'demandeur'),

-- Plus d'utilisateurs pour les organisations
(31, 'Jean-Baptiste', 'Kouassi', 'jb.kouassi@cnps.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 20 30 40 50', 'demandeur'),
(32, 'Marie-Claire', 'Ahoussi', 'mc.ahoussi@cie.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 60 70 80 90', 'demandeur'),
(33, 'Patrice', 'N\'Guessan', 'patrice.nguessan@sodeci.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 10 20 30 40', 'demandeur'),
(34, 'Evelyne', 'Brou', 'evelyne.brou@portabidjan.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 50 60 70 80', 'demandeur'),

-- Collectivités territoriales
(47, 'Henriette', 'Dagri', 'henriette.dagri@abidjan.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 90 80 70 60', 'demandeur'),
(48, 'Robert', 'Beugré', 'robert.beugre@yamoussoukro.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 40 30 20 10', 'demandeur'),
(49, 'Akissi', 'Kouamé', 'akissi.kouame@sassandra.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 80 70 60 50', 'demandeur'),

-- Universités
(41, 'Professeur', 'Konaté', 'prof.konate@univ-fhb.edu.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 70 60 50 40', 'demandeur'),
(42, 'Docteur', 'Yoboué', 'dr.yoboue@univ-ao.edu.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 30 20 10 00', 'demandeur'),
(43, 'Ingénieur', 'Akoto', 'ing.akoto@inphb.edu.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 60 50 40 30', 'demandeur'),

-- CHU
(44, 'Docteur', 'Assi', 'dr.assi@chu-cocody.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 50 40 30 20', 'demandeur'),
(45, 'Infirmière', 'Gbané', 'inf.gbane@chu-treichville.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 20 10 00 99', 'demandeur'),
(46, 'Pharmacien', 'Dago', 'pharm.dago@chu-bouake.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 40 30 20 10', 'demandeur');

-- ===============================
-- 4. Enveloppes budgétaires complètes 2025
-- ===============================
INSERT INTO `enveloppes_budgetaires` (`organisme_id`, `annee`, `montant_total`, `montant_utilise`) VALUES
-- Ministères - Budgets en millions de FCFA
(1, 2025, 50000000000.00, 0.00),  -- Santé : 50 milliards
(2, 2025, 75000000000.00, 0.00),  -- Education : 75 milliards
(3, 2025, 25000000000.00, 0.00),  -- Enseignement Supérieur : 25 milliards
(4, 2025, 40000000000.00, 0.00),  -- Agriculture : 40 milliards
(5, 2025, 15000000000.00, 0.00),  -- Ressources Animales : 15 milliards
(6, 2025, 20000000000.00, 0.00),  -- Eaux et Forêts : 20 milliards
(7, 2025, 30000000000.00, 0.00),  -- Environnement : 30 milliards
(8, 2025, 60000000000.00, 0.00),  -- Mines et Energie : 60 milliards
(9, 2025, 45000000000.00, 0.00),  -- Transports : 45 milliards
(10, 2025, 80000000000.00, 0.00), -- Equipement Routier : 80 milliards
(11, 2025, 35000000000.00, 0.00), -- Construction : 35 milliards
(12, 2025, 20000000000.00, 0.00), -- Industrie : 20 milliards
(13, 2025, 25000000000.00, 0.00), -- Commerce : 25 milliards
(14, 2025, 15000000000.00, 0.00), -- Artisanat et PME : 15 milliards
(15, 2025, 12000000000.00, 0.00), -- Tourisme : 12 milliards
(16, 2025, 8000000000.00, 0.00),  -- Culture : 8 milliards
(17, 2025, 18000000000.00, 0.00), -- Jeunesse et Sports : 18 milliards
(18, 2025, 10000000000.00, 0.00), -- Femme et Famille : 10 milliards
(19, 2025, 22000000000.00, 0.00), -- Emploi : 22 milliards
(20, 2025, 15000000000.00, 0.00), -- Fonction Publique : 15 milliards

-- Organisations publiques
(31, 2025, 5000000000.00, 0.00),  -- CNPS : 5 milliards
(32, 2025, 8000000000.00, 0.00),  -- CIE : 8 milliards
(33, 2025, 6000000000.00, 0.00),  -- SODECI : 6 milliards
(34, 2025, 10000000000.00, 0.00), -- Port d'Abidjan : 10 milliards
(35, 2025, 3000000000.00, 0.00),  -- ANDE : 3 milliards
(36, 2025, 2000000000.00, 0.00),  -- AGEFOP : 2 milliards

-- Universités et CHU
(41, 2025, 8000000000.00, 0.00),  -- Université FHB : 8 milliards
(42, 2025, 6000000000.00, 0.00),  -- Université Alassane Ouattara : 6 milliards
(43, 2025, 5000000000.00, 0.00),  -- INPHB : 5 milliards
(44, 2025, 12000000000.00, 0.00), -- CHU Cocody : 12 milliards
(45, 2025, 10000000000.00, 0.00), -- CHU Treichville : 10 milliards
(46, 2025, 8000000000.00, 0.00),  -- CHU Bouaké : 8 milliards

-- Collectivités territoriales
(47, 2025, 50000000000.00, 0.00), -- District d'Abidjan : 50 milliards
(48, 2025, 15000000000.00, 0.00), -- District de Yamoussoukro : 15 milliards
(49, 2025, 5000000000.00, 0.00),  -- Conseil Régional Sassandra : 5 milliards
(50, 2025, 3000000000.00, 0.00),  -- Conseil Régional Montagnes : 3 milliards
(51, 2025, 2500000000.00, 0.00),  -- Conseil Régional Gbôklé : 2.5 milliards
(52, 2025, 4000000000.00, 0.00),  -- Conseil Régional Haut-Sassandra : 4 milliards
(53, 2025, 3500000000.00, 0.00),  -- Conseil Régional Marahoué : 3.5 milliards
(54, 2025, 2000000000.00, 0.00),  -- Conseil Régional Tonkpi : 2 milliards
(55, 2025, 1800000000.00, 0.00),  -- Conseil Régional Cavally : 1.8 milliards
(56, 2025, 2200000000.00, 0.00),  -- Conseil Régional Guémon : 2.2 milliards
(57, 2025, 2800000000.00, 0.00),  -- Conseil Régional Worodougou : 2.8 milliards
(58, 2025, 1500000000.00, 0.00),  -- Conseil Régional Bafing : 1.5 milliards
(59, 2025, 1700000000.00, 0.00),  -- Conseil Régional Kabadougou : 1.7 milliards
(60, 2025, 2100000000.00, 0.00);  -- Conseil Régional Denguelé : 2.1 milliards

-- ===============================
-- 5. DEMANDES MASSSIVES (DÉSACTIVÉ)
-- ===============================
-- La procédure stockée a été retirée car elle n'est pas compatible
-- avec le script d'exécution `run_sql.php`.

-- Ajout de quelques demandes pour que les insertions suivantes fonctionnent
INSERT INTO `demandes` (`id`, `organisme_id`, `utilisateur_id`, `instructeur_charge`, `titre`, `description`, `statut`, `budget_demande`) VALUES
(1, 2, 2, 1, 'Projet de forage de puits', 'Forage de 5 puits dans la région du Sassandra-Marahoué.', 'deposé', 25000000),
(2, 2, 2, 1, 'Réhabilitation école primaire', 'Réhabilitation de l\'école primaire de Gagnoa.', 'en_instruction', 75000000),
(3, 1, 2, 1, 'Subvention équipement agricole', 'Achat de tracteurs pour la coopérative de Daloa.', 'validé', 120000000),
(4, 1, 2, 1, 'Projet de reboisement', 'Reboisement de 100 hectares de forêt classée.', 'rejeté', 45000000),
(5, 2, 2, 1, 'Construction centre de santé', 'Construction d\'un centre de santé à Man.', 'en_attente_commission', 250000000),
(15, 2, 2, 1, 'Réfection routes en plastique recyclé', 'Projet pilote de réfection de routes.', 'deposé', 180000000),
(21, 1, 2, 1, 'Hôpital éco-responsable', 'Construction d\'un hôpital utilisant des matériaux durables.', 'en_instruction', 450000000),
(27, 2, 2, 1, 'Micro-grids villages isolés', 'Installation de micro-réseaux électriques solaires.', 'validé', 320000000);

-- Mettre à jour les enveloppes budgétaires utilisées
UPDATE `enveloppes_budgetaires` eb
JOIN (
  SELECT organisme_id, SUM(budget_demande) AS somme
  FROM demandes
  WHERE statut = 'validé' AND YEAR(cree_le) = 2025
  GROUP BY organisme_id
) d ON d.organisme_id = eb.organisme_id AND eb.annee = 2025
SET eb.montant_utilise = d.somme;

-- ===============================
-- 5. Historique de statuts & Notifications
-- ===============================
-- Exemple simple, pas exhaustif
INSERT INTO `demande_historique` (`demande_id`, `utilisateur_id`, `ancien_statut`, `nouveau_statut`, `commentaire`) VALUES
(1, 2, 'brouillon', 'deposé', 'Dossier complet, soumis.'),
(2, 2, 'deposé', 'en_instruction', 'Accepté pour instruction.'),
(3, 1, 'en_instruction', 'validé', 'Avis favorable.'),
(4, 1, 'deposé', 'rejeté', 'Dossier incomplet.'),
(5, 2, 'deposé', 'en_attente_commission', 'Instruction terminée.');

INSERT INTO `notifications` (`utilisateur_id`, `demande_id`, `message`, `est_lu`) VALUES
(4, 15, 'Votre demande "Réfection routes en plastique recyclé" a été déposée.', FALSE),
(5, 21, 'Votre demande "Hôpital éco-responsable" est passée en instruction.', FALSE),
(6, 27, 'Votre demande "Micro-grids villages isolés" a été acceptée.', FALSE);

-- Fin du script de simulation

-- ===============================
-- 6. Critères d'évaluation génériques (DÉSACTIVÉ)
-- ===============================
-- La structure des tables `regles` et `regle_conditions` a été remplacée par `regles_metier`.
-- Le code suivant est conservé à titre d'archive mais ne doit pas être exécuté.
/*
INSERT INTO `regles` (`code`, `message_echec`, `est_active`) VALUES
('BUDGET_COHERENT', 'Le budget demandé semble disproportionné par rapport à la description du projet.', 1),
('PROJET_FAISABLE', 'La faisabilité technique du projet n'est pas clairement établie dans la description.', 1),
('IMPACT_SOCIAL', 'L'impact social ou communautaire du projet pourrait être mieux démontré.', 1),
('DESCRIPTION_CLAIRE', 'La description du projet manque de détails techniques ou d'objectifs clairs.', 1);

INSERT INTO `regle_conditions` (`regle_id`, `champ`, `operateur`, `valeur`) VALUES
-- Condition pour BUDGET_COHERENT (exemple simple : budget > 1000)
((SELECT id FROM regles WHERE code = 'BUDGET_COHERENT'), 'budget_demande', '>', '1000'),

-- Condition pour PROJET_FAISABLE (exemple : description contient 'faisable' ou 'étude')
((SELECT id FROM regles WHERE code = 'PROJET_FAISABLE'), 'description', 'CONTAINS', 'faisable'),

-- Condition pour IMPACT_SOCIAL (exemple : description contient 'social' ou 'communautaire')
((SELECT id FROM regles WHERE code = 'IMPACT_SOCIAL'), 'description', 'CONTAINS', 'social'),

-- Condition pour DESCRIPTION_CLAIRE (exemple : la longueur de la description > 50 caractères)
((SELECT id FROM regles WHERE code = 'DESCRIPTION_CLAIRE'), 'description', '>', '50');
*/
