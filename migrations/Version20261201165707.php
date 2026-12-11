<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201165707 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE exercise_participants (exercise_id UUID NOT NULL, account_id UUID NOT NULL, registered_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX uniq_exercise_participants ON exercise_participants (exercise_id, account_id)');
        $this->addSql('CREATE TABLE exercises (structure_id UUID NOT NULL, title VARCHAR(120) NOT NULL, scenario TEXT NOT NULL, scheduled_on VARCHAR(10) NOT NULL, status VARCHAR(20) NOT NULL, planned_by UUID NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_exercises_structure ON exercises (structure_id, scheduled_on)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE exercise_participants');
        $this->addSql('DROP TABLE exercises');
    }
}
