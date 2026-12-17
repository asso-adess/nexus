<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201171938 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE themes (code VARCHAR(60) NOT NULL, label_fr VARCHAR(120) NOT NULL, label_en VARCHAR(120) NOT NULL, keywords VARCHAR(1300) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX uniq_themes_code ON themes (code)');
        $this->addSql('ALTER TABLE knowledge_articles ADD themes VARCHAR(1000) DEFAULT \'\' NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE themes');
        $this->addSql('ALTER TABLE knowledge_articles DROP themes');
    }
}
