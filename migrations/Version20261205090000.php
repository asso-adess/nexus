<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * LOT 01, traceability: the append-only history of decisions on accounts, memberships and habilitations.
 */
final class Version20261205090000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'History of decisions on accounts, memberships and habilitations';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE decision_records (kind VARCHAR(40) NOT NULL, account_id UUID NOT NULL, structure_id UUID DEFAULT NULL, previous_value VARCHAR(40) DEFAULT NULL, new_value VARCHAR(40) DEFAULT NULL, decided_by UUID NOT NULL, decided_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_decision_records_structure ON decision_records (structure_id, decided_at)');
        $this->addSql('CREATE INDEX idx_decision_records_account ON decision_records (account_id, decided_at)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE decision_records');
    }
}
