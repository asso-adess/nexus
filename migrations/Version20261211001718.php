<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Issue #96 (AI-03): AI processing needs an express activation per structure, distinct from its
 * budget. Existing budgets start deactivated: a platform administrator activates them expressly.
 */
final class Version20261211001718 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Express activation of AI processing per structure';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE ai_budgets ADD enabled BOOLEAN DEFAULT false NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE ai_budgets DROP enabled');
    }
}
