<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260306121042 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création des tables evenement, jeu, livre et recette';
    }

    public function up(Schema $schema): void
    {
        // On crée uniquement les tables qui n'existent pas encore
        $this->addSql('CREATE TABLE evenement (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, date_debut DATETIME NOT NULL, date_fin DATETIME DEFAULT NULL, lieu VARCHAR(255) NOT NULL, prix NUMERIC(10, 2) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE jeu (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, plateforme VARCHAR(255) NOT NULL, note DOUBLE PRECISION NOT NULL, prix NUMERIC(10, 2) NOT NULL, date_sortie DATETIME NOT NULL, nb_avis INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE livre (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, auteur VARCHAR(255) NOT NULL, prix NUMERIC(10, 2) NOT NULL, date_publication DATETIME NOT NULL, disponible TINYINT NOT NULL, nb_pages INT NOT NULL, genre VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE recette (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, temps_preparation INT NOT NULL, difficulte INT NOT NULL, categorie VARCHAR(255) NOT NULL, date_publication DATETIME NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        // Méthode pour annuler la migration
        $this->addSql('DROP TABLE evenement');
        $this->addSql('DROP TABLE jeu');
        $this->addSql('DROP TABLE livre');
        $this->addSql('DROP TABLE recette');
    }
}