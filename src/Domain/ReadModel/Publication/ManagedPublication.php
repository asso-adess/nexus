<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

/**
 * A publication as its structure's coordinators see it, with what the reader may do with it.
 */
final readonly class ManagedPublication
{
    /**
     * @param list<string> $transitions workflow transitions the reader may apply now
     */
    public function __construct(
        public PublicationDetails $publication,
        public array $transitions,
    ) {}
}
