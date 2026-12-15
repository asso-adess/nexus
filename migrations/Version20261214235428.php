<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Mandates, functions and delegations (issue #119, LOT 01 step 3): distinct from the membership and
 * from the habilitation. Nothing is taken over: a mandate is only recorded from its proof.
 */
final class Version20261214235428 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Mandates and functions held in the structures, and delegations given from them';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE delegations (structure_id UUID NOT NULL, mandate_id UUID NOT NULL, delegator_id UUID NOT NULL, delegate_id UUID NOT NULL, power VARCHAR(40) NOT NULL, object_label VARCHAR(190) NOT NULL, reference VARCHAR(190) NOT NULL, starts_on VARCHAR NOT NULL, ends_on VARCHAR NOT NULL, granted_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, revoked_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, revoked_by UUID DEFAULT NULL, version INT DEFAULT 1 NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_delegations_structure ON delegations (structure_id, granted_at)');
        $this->addSql('CREATE INDEX idx_delegations_delegate ON delegations (delegate_id)');
        $this->addSql('CREATE TABLE mandates (account_id UUID NOT NULL, structure_id UUID NOT NULL, held_function VARCHAR(40) NOT NULL, basis VARCHAR(20) NOT NULL, designation_reference VARCHAR(190) NOT NULL, starts_on VARCHAR NOT NULL, ends_on VARCHAR DEFAULT NULL, signing_power BOOLEAN NOT NULL, recorded_by UUID NOT NULL, recorded_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, ended_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, ended_by UUID DEFAULT NULL, end_reference VARCHAR(190) DEFAULT NULL, version INT DEFAULT 1 NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_mandates_structure ON mandates (structure_id, recorded_at)');
        $this->addSql('CREATE INDEX idx_mandates_account ON mandates (account_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE delegations');
        $this->addSql('DROP TABLE mandates');
    }
}
