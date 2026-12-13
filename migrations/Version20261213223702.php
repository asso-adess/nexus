<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Document catalogue (issue #114, LOT 01 step 6, DOC-01): documents of the structures, their
 * numbered versions with whoever wrote them, and their history (added to, never changed).
 */
final class Version20261213223702 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Documents, document versions and document history';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE document_events (document_id UUID NOT NULL, kind VARCHAR(30) NOT NULL, version_number INT DEFAULT NULL, previous_value VARCHAR(300) DEFAULT NULL, actor_id UUID NOT NULL, occurred_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_document_events_document ON document_events (document_id, occurred_at)');
        $this->addSql('CREATE TABLE document_versions (document_id UUID NOT NULL, number INT NOT NULL, content TEXT NOT NULL, author_id UUID NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, status VARCHAR(20) NOT NULL, approved_by UUID DEFAULT NULL, effective_from TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, writers JSON NOT NULL, version INT DEFAULT 1 NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_document_versions_status ON document_versions (document_id, status)');
        $this->addSql('CREATE UNIQUE INDEX uniq_document_versions_number ON document_versions (document_id, number)');
        $this->addSql('CREATE TABLE documents (structure_id UUID NOT NULL, reference VARCHAR(50) NOT NULL, title VARCHAR NOT NULL, classification VARCHAR(100) DEFAULT NULL, created_by UUID NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, last_version_number INT NOT NULL, in_force_version_number INT DEFAULT NULL, version INT DEFAULT 1 NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_documents_structure ON documents (structure_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE document_events');
        $this->addSql('DROP TABLE document_versions');
        $this->addSql('DROP TABLE documents');
    }
}
