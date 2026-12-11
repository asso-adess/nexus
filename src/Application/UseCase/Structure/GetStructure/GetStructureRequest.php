<?php

declare(strict_types=1);

namespace App\Application\UseCase\Structure\GetStructure;

use App\Application\UseCase\UseCaseRequestInterface;

/**
 * Looks a structure up by its id or, when $byCode is true, by its public code.
 */
final readonly class GetStructureRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $idOrCode,
        public bool $byCode = false,
    ) {}
}
