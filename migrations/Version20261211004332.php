<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Two-factor authentication (issue #95): the secret of the authenticator application (active
 * or proposed), the fingerprints of the single-use recovery codes and the last time step
 * accepted, so that a one-time password is never used twice.
 */
final class Version20261211004332 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Second factor of accounts (time-based one-time passwords and recovery codes)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE accounts ADD totp_secret VARCHAR(64) DEFAULT NULL');
        $this->addSql('ALTER TABLE accounts ADD pending_totp_secret VARCHAR(64) DEFAULT NULL');
        $this->addSql('ALTER TABLE accounts ADD recovery_codes VARCHAR(1000) DEFAULT NULL');
        $this->addSql('ALTER TABLE accounts ADD last_totp_step INT DEFAULT 0 NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE accounts DROP totp_secret');
        $this->addSql('ALTER TABLE accounts DROP pending_totp_secret');
        $this->addSql('ALTER TABLE accounts DROP recovery_codes');
        $this->addSql('ALTER TABLE accounts DROP last_totp_step');
    }
}
