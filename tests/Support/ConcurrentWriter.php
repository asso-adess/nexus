<?php

declare(strict_types=1);

namespace App\Tests\Support;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\OnFlushEventArgs;
use Doctrine\ORM\Events;

/**
 * Test double for simultaneous operations (ADR 0024): once armed, it plays "someone else" who
 * saves the same record just before the next write of a versioned entity, by raising its
 * version in the database. That write then finds a stale copy and is refused, exactly as when
 * two requests decide on the same record at the same moment.
 *
 * The state is static so that it survives the kernel reboots of the test client between
 * requests, as for the other doubles; tests and scenarios disarm it when they end.
 */
#[AsDoctrineListener(event: Events::onFlush)]
final class ConcurrentWriter
{
    private static bool $armed = false;
    private static ?string $interferedWith = null;

    public static function interfereWithNextWrite(): void
    {
        self::$armed = true;
        self::$interferedWith = null;
    }

    public static function disarm(): void
    {
        self::$armed = false;
        self::$interferedWith = null;
    }

    /**
     * The class of the record changed behind the back of the tested operation, if any.
     */
    public static function interferedWith(): ?string
    {
        return self::$interferedWith;
    }

    public function onFlush(OnFlushEventArgs $args): void
    {
        if (!self::$armed) {
            return;
        }
        $entityManager = $args->getObjectManager();
        foreach ($entityManager->getUnitOfWork()->getScheduledEntityUpdates() as $entity) {
            $metadata = $entityManager->getClassMetadata($entity::class);
            if (!$metadata->isVersioned || null === $metadata->versionField) {
                continue;
            }
            self::$armed = false;
            self::$interferedWith = $entity::class;
            $idField = $metadata->getSingleIdentifierFieldName();
            $version = $metadata->getColumnName($metadata->versionField);
            $entityManager->getConnection()->executeStatement(
                \sprintf('UPDATE %s SET %s = %s + 1 WHERE %s = ?', $metadata->getTableName(), $version, $version, $metadata->getSingleIdentifierColumnName()),
                [$metadata->getFieldValue($entity, $idField)],
                [$metadata->getTypeOfField($idField) ?? 'string'],
            );

            return;
        }
    }
}
