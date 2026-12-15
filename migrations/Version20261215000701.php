<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Issue #120: an exceptional access keeps the title under which it was decided (the mandate or the
 * delegation of the competent authority). Accesses decided before stay without one: none is
 * invented for them.
 */
final class Version20261215000701 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Title under which an exceptional access was decided';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE exceptional_accesses ADD decided_as VARCHAR(80) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE exceptional_accesses DROP decided_as');
    }
}
