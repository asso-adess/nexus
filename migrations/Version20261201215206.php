<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Blog translations (#77): an article and its translations share a translation key, one per language.
 */
final class Version20261201215206 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Blog translations: articles linked by a translation key';
    }

    public function up(Schema $schema): void
    {
        // Every existing article starts its own group of translations.
        $this->addSql('ALTER TABLE publications ADD translation_key UUID DEFAULT NULL');
        $this->addSql('UPDATE publications SET translation_key = id');
        $this->addSql('ALTER TABLE publications ALTER translation_key SET NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX uniq_publications_translation ON publications (translation_key, language)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX uniq_publications_translation');
        $this->addSql('ALTER TABLE publications DROP translation_key');
    }
}
