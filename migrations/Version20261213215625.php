<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Optimistic locking (issue #111, ADR 0024): a version number on each entity that is changed
 * after its creation. Existing rows start at 1; a write made on a stale copy is then refused.
 */
final class Version20261213215625 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Version number (optimistic locking) on the entities changed after their creation';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE accounts ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE ai_budgets ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE ai_suggestions ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE contributions ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE exceptional_accesses ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE exercises ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE knowledge_articles ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE media ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE member_preferences ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE member_skills ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE membership_applications ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE memberships ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE mission_participations ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE publications ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE studies ADD version INT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE themes ADD version INT DEFAULT 1 NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE accounts DROP version');
        $this->addSql('ALTER TABLE ai_budgets DROP version');
        $this->addSql('ALTER TABLE ai_suggestions DROP version');
        $this->addSql('ALTER TABLE contributions DROP version');
        $this->addSql('ALTER TABLE exceptional_accesses DROP version');
        $this->addSql('ALTER TABLE exercises DROP version');
        $this->addSql('ALTER TABLE knowledge_articles DROP version');
        $this->addSql('ALTER TABLE media DROP version');
        $this->addSql('ALTER TABLE member_preferences DROP version');
        $this->addSql('ALTER TABLE member_skills DROP version');
        $this->addSql('ALTER TABLE membership_applications DROP version');
        $this->addSql('ALTER TABLE memberships DROP version');
        $this->addSql('ALTER TABLE mission_participations DROP version');
        $this->addSql('ALTER TABLE publications DROP version');
        $this->addSql('ALTER TABLE studies DROP version');
        $this->addSql('ALTER TABLE themes DROP version');
    }
}
