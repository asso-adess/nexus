<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Blog editorial workflow (#75): version history and last modification date of the publications.
 */
final class Version20261201212639 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Blog workflow: publication revisions and updated_at';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE publication_revisions (publication_id UUID NOT NULL, number INT NOT NULL, title VARCHAR(160) NOT NULL, body TEXT NOT NULL, editor_id UUID NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX uniq_publication_revisions_number ON publication_revisions (publication_id, number)');
        $this->addSql('ALTER TABLE publications ADD updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL');
        $this->addSql('UPDATE publications SET updated_at = COALESCE(published_at, created_at)');
        $this->addSql('ALTER TABLE publications ALTER updated_at SET NOT NULL');
        // Existing publications start their history with their current content as version 1.
        $this->addSql('INSERT INTO publication_revisions (id, publication_id, number, title, body, editor_id, created_at) SELECT gen_random_uuid(), id, 1, title, body, author_id, created_at FROM publications');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE publication_revisions');
        $this->addSql('ALTER TABLE publications DROP updated_at');
    }
}
