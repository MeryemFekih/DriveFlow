<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260220131030 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE car DROP FOREIGN KEY `FK_773DE69D7B39D312`');
        $this->addSql('DROP INDEX IDX_773DE69D7B39D312 ON car');
        $this->addSql('ALTER TABLE car ADD available TINYINT NOT NULL, ADD fuel_type VARCHAR(20) NOT NULL, DROP competition_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE car ADD competition_id INT DEFAULT NULL, DROP available, DROP fuel_type');
        $this->addSql('ALTER TABLE car ADD CONSTRAINT `FK_773DE69D7B39D312` FOREIGN KEY (competition_id) REFERENCES competition (id)');
        $this->addSql('CREATE INDEX IDX_773DE69D7B39D312 ON car (competition_id)');
    }
}
