<?php

declare(strict_types=1);

namespace App\Tests\Api;

use Doctrine\DBAL\Connection;
use PHPUnit\Framework\Attributes\Before;

/**
 * Empties every table before each test: the schema comes from the migrations (make test-db).
 */
trait DatabaseResetTrait
{
    #[Before]
    protected function resetDatabase(): void
    {
        self::bootKernel();
        $connection = self::getContainer()->get(Connection::class);
        /** @var list<string> $tables */
        $tables = $connection->fetchFirstColumn("SELECT tablename FROM pg_tables WHERE schemaname = 'public' AND tablename <> 'doctrine_migration_versions'");
        if ([] !== $tables) {
            $connection->executeStatement('TRUNCATE '.implode(', ', array_map(static fn (string $t): string => '"'.$t.'"', $tables)).' RESTART IDENTITY CASCADE');
        }
        self::ensureKernelShutdown();
    }
}
