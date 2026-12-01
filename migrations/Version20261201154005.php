<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201154005 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE member_skills (account_id UUID NOT NULL, skill_id UUID NOT NULL, level VARCHAR(20) NOT NULL, status VARCHAR(20) NOT NULL, verified_by UUID DEFAULT NULL, verified_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, declared_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_member_skills_skill ON member_skills (skill_id, status)');
        $this->addSql('CREATE UNIQUE INDEX uniq_member_skills_account_skill ON member_skills (account_id, skill_id)');
        $this->addSql('CREATE TABLE skills (code VARCHAR(60) NOT NULL, label_fr VARCHAR(120) NOT NULL, label_en VARCHAR(120) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX uniq_skills_code ON skills (code)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE member_skills');
        $this->addSql('DROP TABLE skills');
    }
}
