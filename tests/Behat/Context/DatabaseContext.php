<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use Behat\Behat\Context\Context;
use Behat\Hook\BeforeScenario;
use Doctrine\DBAL\Connection;

/**
 * Every scenario starts from an empty database (the schema comes from the migrations).
 */
final readonly class DatabaseContext implements Context
{
    public function __construct(
        private Connection $connection,
    ) {}

    #[BeforeScenario]
    public function purgeDatabase(): void
    {
        /** @var list<string> $tables */
        $tables = $this->connection->fetchFirstColumn(
            "SELECT tablename FROM pg_tables WHERE schemaname = 'public' AND tablename <> 'doctrine_migration_versions'",
        );

        if ([] === $tables) {
            return;
        }

        $this->connection->executeStatement(\sprintf(
            'TRUNCATE %s RESTART IDENTITY CASCADE',
            implode(', ', array_map(static fn (string $table): string => '"'.$table.'"', $tables)),
        ));
    }
}
