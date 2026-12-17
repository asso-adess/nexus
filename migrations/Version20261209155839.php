<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * LOT 01, step 2: the diffusion of an article outside its structure and its processing by an AI
 * need express decisions, distinct from the validation of its content, kept in an append-only
 * history. Existing articles start without authorisation: they stay inside their structure until
 * a habilitated person authorises their diffusion.
 */
final class Version20261209155839 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Diffusion and AI processing authorisations of knowledge articles, with their history';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE knowledge_article_decisions (article_id UUID NOT NULL, structure_id UUID NOT NULL, kind VARCHAR(40) NOT NULL, scope VARCHAR(20) NOT NULL, decided_by UUID NOT NULL, decided_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_article_decisions_article ON knowledge_article_decisions (article_id, decided_at)');
        $this->addSql('ALTER TABLE knowledge_articles ADD authorised_level VARCHAR(20) DEFAULT NULL');
        $this->addSql('ALTER TABLE knowledge_articles ADD ai_processing_allowed BOOLEAN DEFAULT false NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE knowledge_article_decisions');
        $this->addSql('ALTER TABLE knowledge_articles DROP authorised_level');
        $this->addSql('ALTER TABLE knowledge_articles DROP ai_processing_allowed');
    }
}
