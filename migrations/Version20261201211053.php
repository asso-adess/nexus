<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Blog taxonomy (#73): categories of a structure's blog, category and tags of the publications.
 */
final class Version20261201211053 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Blog taxonomy: blog categories, publication category and tags';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE blog_categories (structure_id UUID NOT NULL, slug VARCHAR(60) NOT NULL, names VARCHAR(1000) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX uniq_blog_categories_slug ON blog_categories (structure_id, slug)');
        $this->addSql('ALTER TABLE publications ADD category_id UUID DEFAULT NULL');
        $this->addSql('ALTER TABLE publications ADD tags VARCHAR(700) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE publications ALTER tags DROP DEFAULT');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE blog_categories');
        $this->addSql('ALTER TABLE publications DROP category_id');
        $this->addSql('ALTER TABLE publications DROP tags');
    }
}
