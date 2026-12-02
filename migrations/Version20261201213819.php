<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Blog content and media (#76): articles become blocks, with a cover and an excerpt; structures get a media library.
 */
final class Version20261201213819 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Blog content blocks, cover image, excerpt and media libraries';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE media (structure_id UUID NOT NULL, storage_key VARCHAR(255) NOT NULL, file_name VARCHAR(200) NOT NULL, type VARCHAR(20) NOT NULL, bytes INT NOT NULL, width INT NOT NULL, height INT NOT NULL, alt VARCHAR(200) NOT NULL, uploaded_by UUID NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_media_structure ON media (structure_id, created_at)');
        $this->addSql('ALTER TABLE publication_revisions RENAME COLUMN body TO content');
        $this->addSql('ALTER TABLE publications ADD excerpt TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE publications ADD cover_id UUID DEFAULT NULL');
        $this->addSql('ALTER TABLE publications RENAME COLUMN body TO content');
        // Existing texts become paragraphs (separated by blank lines), the JSON form of ContentBlocks.
        $this->addSql("UPDATE publications SET content = COALESCE((SELECT json_agg(json_build_object('type', 'paragraph', 'text', btrim(part, E' \\t\\r\\n')) ORDER BY n)::text FROM regexp_split_to_table(content, E'\\r?\\n\\s*\\r?\\n') WITH ORDINALITY AS t(part, n) WHERE btrim(part, E' \\t\\r\\n') <> ''), '[{\"type\":\"paragraph\",\"text\":\"-\"}]')");
        $this->addSql("UPDATE publication_revisions SET content = COALESCE((SELECT json_agg(json_build_object('type', 'paragraph', 'text', btrim(part, E' \\t\\r\\n')) ORDER BY n)::text FROM regexp_split_to_table(content, E'\\r?\\n\\s*\\r?\\n') WITH ORDINALITY AS t(part, n) WHERE btrim(part, E' \\t\\r\\n') <> ''), '[{\"type\":\"paragraph\",\"text\":\"-\"}]')");
    }

    public function down(Schema $schema): void
    {
        $this->addSql("UPDATE publications SET content = (SELECT string_agg(COALESCE(b->>'text', b->>'caption', ''), E'\\n\\n') FROM json_array_elements(content::json) AS b)");
        $this->addSql("UPDATE publication_revisions SET content = (SELECT string_agg(COALESCE(b->>'text', b->>'caption', ''), E'\\n\\n') FROM json_array_elements(content::json) AS b)");
        $this->addSql('DROP TABLE media');
        $this->addSql('ALTER TABLE publication_revisions RENAME COLUMN content TO body');
        $this->addSql('ALTER TABLE publications DROP excerpt');
        $this->addSql('ALTER TABLE publications DROP cover_id');
        $this->addSql('ALTER TABLE publications RENAME COLUMN content TO body');
    }
}
