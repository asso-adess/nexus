<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Blog SEO (#74): address (slug) unique per site, title and description for search engines.
 */
final class Version20261201205428 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Blog SEO: publication slug, meta title and meta description';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE publications ADD slug VARCHAR(60) DEFAULT NULL');
        // Existing publications get an address derived from their identifier, unique by construction.
        $this->addSql("UPDATE publications SET slug = 'article-' || REPLACE(CAST(id AS VARCHAR), '-', '')");
        $this->addSql('ALTER TABLE publications ALTER slug SET NOT NULL');
        $this->addSql('ALTER TABLE publications ADD meta_title VARCHAR(70) DEFAULT NULL');
        $this->addSql('ALTER TABLE publications ADD meta_description VARCHAR(160) DEFAULT NULL');
        $this->addSql('CREATE UNIQUE INDEX uniq_publications_slug ON publications (structure_id, language, slug)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX uniq_publications_slug');
        $this->addSql('ALTER TABLE publications DROP slug');
        $this->addSql('ALTER TABLE publications DROP meta_title');
        $this->addSql('ALTER TABLE publications DROP meta_description');
    }
}
