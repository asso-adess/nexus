<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Blog search (#78): the searched text of each article, kept by the entity.
 */
final class Version20261201220252 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Blog search: normalised search text of the publications';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE publications ADD search_text TEXT DEFAULT NULL');
        // Same normalisation as SearchQuery::normalize() for the usual Latin accents: title, excerpt
        // and the texts and captions of the blocks, lower-cased ASCII words separated by spaces.
        $this->addSql(<<<'SQL'
            UPDATE publications SET search_text = btrim(regexp_replace(translate(replace(replace(lower(
                title || ' ' || COALESCE(excerpt, '') || ' ' ||
                COALESCE((SELECT string_agg(COALESCE(b->>'text', '') || ' ' || COALESCE(b->>'caption', ''), ' ') FROM json_array_elements(content::json) AS b), '')
            ), 'œ', 'oe'), 'æ', 'ae'), 'àâäáãåçéèêëíìîïñóòôöõúùûüýÿ', 'aaaaaaceeeeiiiinooooouuuuyy'), '[^a-z0-9]+', ' ', 'g'))
            SQL);
        $this->addSql('ALTER TABLE publications ALTER search_text SET NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE publications DROP search_text');
    }
}
