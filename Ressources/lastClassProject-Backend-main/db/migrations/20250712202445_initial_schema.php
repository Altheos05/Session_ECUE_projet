<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class InitialSchema extends AbstractMigration
{
    public function up(): void
    {
        $sql = file_get_contents(__DIR__ . '/../../db/schema.sql');
        $this->execute($sql);

        // Création des index via Phinx pour une meilleure gestion
        $this->table('utilisateurs')->addIndex('role')->save();
        $this->table('volumes')->addIndex('date_publication')->save();
        $this->table('articles')->addIndex('auteur_id')->save();
        $this->table('articles')->addIndex('statut')->save();
        $this->table('articles')->addIndex('volume_id')->save();
        // Note: FULLTEXT index n'est pas supporté par TiDB, donc nous ne le recréons pas ici.
        $this->table('evaluations')->addIndex('article_id')->save();
        $this->table('evaluations')->addIndex('evaluateur_id')->save();
        $this->table('annotations')->addIndex('article_id')->save();
        $this->table('messagerie_interne')->addIndex('article_id')->save();
        $this->table('messagerie_interne')->addIndex('destinataire_id')->save();
    }

    public function down(): void
    {
        // Si vous voulez pouvoir annuler, vous mettriez les commandes DROP TABLE ici.
        // Pour une migration initiale, ce n'est pas toujours nécessaire.
        $this->execute('DROP TABLE IF EXISTS `logs`;');
        $this->execute('DROP TABLE IF EXISTS `contenu_site`;');
        $this->execute('DROP TABLE IF EXISTS `messagerie_interne`;');
        $this->execute('DROP TABLE IF EXISTS `annotations`;');
        $this->execute('DROP TABLE IF EXISTS `evaluations`;');
        $this->execute('DROP TABLE IF EXISTS `article_domaine`;');
        $this->execute('DROP TABLE IF EXISTS `articles`;');
        $this->execute('DROP TABLE IF EXISTS `volumes`;');
        $this->execute('DROP TABLE IF EXISTS `domaines`;');
        $this->execute('DROP TABLE IF EXISTS `utilisateurs`;');
    }
}