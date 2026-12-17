<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Remote sign-out (issue #94): each account has a session generation, increased when its open
 * sessions are revoked; a session opened under a former generation is refused.
 */
final class Version20261211000627 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Session generation of accounts (remote sign-out)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE accounts ADD session_generation INT DEFAULT 0 NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE accounts DROP session_generation');
    }
}
