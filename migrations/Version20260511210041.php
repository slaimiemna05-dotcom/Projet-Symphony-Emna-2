<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260511210041 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_IDENTIFIER_EMAILLOGIN ON user');
        $this->addSql('ALTER TABLE user ADD type VARCHAR(255) NOT NULL, ADD nom VARCHAR(20) DEFAULT NULL, ADD prenom VARCHAR(20) DEFAULT NULL, ADD tel NUMERIC(10, 0) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user DROP type, DROP nom, DROP prenom, DROP tel');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAILLOGIN ON user (emaillogin)');
    }
}
