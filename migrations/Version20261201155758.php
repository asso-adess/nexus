<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201155758 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE mission_participations (mission_id UUID NOT NULL, account_id UUID NOT NULL, status VARCHAR(20) NOT NULL, assigned_by UUID DEFAULT NULL, assigned_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_participations_account ON mission_participations (account_id, status)');
        $this->addSql('CREATE UNIQUE INDEX uniq_participations_mission_account ON mission_participations (mission_id, account_id)');
        $this->addSql('CREATE TABLE missions (project_id UUID NOT NULL, structure_id UUID NOT NULL, title VARCHAR(120) NOT NULL, description TEXT NOT NULL, due_on VARCHAR(10) NOT NULL, required_skill VARCHAR(60) DEFAULT NULL, published_by UUID NOT NULL, published_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_missions_project ON missions (project_id)');
        $this->addSql('CREATE INDEX idx_missions_due_on ON missions (due_on)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE mission_participations');
        $this->addSql('DROP TABLE missions');
    }
}
