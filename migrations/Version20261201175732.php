<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201175732 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE ai_budgets (monthly_units INT NOT NULL, set_by UUID NOT NULL, set_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, structure_id UUID NOT NULL, PRIMARY KEY (structure_id))');
        $this->addSql('CREATE TABLE ai_usages (structure_id UUID NOT NULL, account_id UUID NOT NULL, purpose VARCHAR(60) NOT NULL, provider VARCHAR(120) NOT NULL, units INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_ai_usages_structure ON ai_usages (structure_id, created_at)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE ai_budgets');
        $this->addSql('DROP TABLE ai_usages');
    }
}
