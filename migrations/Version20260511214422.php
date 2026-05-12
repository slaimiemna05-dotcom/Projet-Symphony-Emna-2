<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260511214422 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE commentaire ADD fk_pers_id INT NOT NULL');
        $this->addSql('ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BCBA8A0C6F FOREIGN KEY (fk_pers_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_67F068BCBA8A0C6F ON commentaire (fk_pers_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE commentaire DROP FOREIGN KEY FK_67F068BCBA8A0C6F');
        $this->addSql('DROP INDEX IDX_67F068BCBA8A0C6F ON commentaire');
        $this->addSql('ALTER TABLE commentaire DROP fk_pers_id');
    }
}
