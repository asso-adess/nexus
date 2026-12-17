<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201160852 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE activity_log_entries (account_id UUID NOT NULL, day VARCHAR(10) NOT NULL, title VARCHAR(120) NOT NULL, minutes INT DEFAULT NULL, source VARCHAR(30) NOT NULL, contribution_id UUID DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_activity_log_account ON activity_log_entries (account_id, day)');
        $this->addSql('CREATE UNIQUE INDEX uniq_activity_log_contribution ON activity_log_entries (contribution_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE activity_log_entries');
    }
}
