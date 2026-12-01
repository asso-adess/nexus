<?php

declare(strict_types=1);

namespace App\Application\UseCase\Activity\AddActivityEntry;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class AddActivityEntryRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $day,
        public string $title,
        public ?int $minutes = null,
    ) {}
}
