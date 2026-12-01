<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201161342 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE attestations (code VARCHAR(14) NOT NULL, account_id UUID NOT NULL, structure_id UUID NOT NULL, holder_name VARCHAR(120) NOT NULL, structure_name VARCHAR(120) NOT NULL, validated_minutes INT NOT NULL, verified_skills VARCHAR(1000) NOT NULL, issued_by UUID NOT NULL, issued_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_attestations_account ON attestations (account_id)');
        $this->addSql('CREATE INDEX idx_attestations_structure ON attestations (structure_id)');
        $this->addSql('CREATE UNIQUE INDEX uniq_attestations_code ON attestations (code)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE attestations');
    }
}
