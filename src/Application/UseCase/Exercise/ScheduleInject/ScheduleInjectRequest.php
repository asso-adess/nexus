<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\ScheduleInject;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ScheduleInjectRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $exerciseId,
        public string $title,
        public string $message,
        public int $offsetMinutes,
    ) {}
}
