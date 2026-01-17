<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251005202355 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE users ADD name VARCHAR(180) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E95E237E06 ON users (name)');
        $this->addSql('CREATE TABLE job (uuid VARCHAR(255) NOT NULL, called_by_id VARCHAR(255) DEFAULT NULL, command_class VARCHAR(255) NOT NULL, parameters LONGTEXT NOT NULL COMMENT \'(DC2Type:array)\', run_tries INT NOT NULL, progress INT NOT NULL, success TINYINT(1) NOT NULL, output LONGTEXT DEFAULT NULL, file_location VARCHAR(255) DEFAULT NULL, file_name VARCHAR(255) DEFAULT NULL, INDEX IDX_FBD8E0F8B2200C33 (called_by_id), PRIMARY KEY(uuid)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE job ADD CONSTRAINT FK_FBD8E0F8B2200C33 FOREIGN KEY (called_by_id) REFERENCES user (uuid)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_1483A5E95E237E06 ON users');
        $this->addSql('ALTER TABLE users DROP name');
        $this->addSql('DROP TABLE job');
    }
}
