<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\ListMyFunctions;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Mandate\MyFunctions;

final readonly class ListMyFunctionsResponse implements UseCaseResponseInterface
{
    public function __construct(
        public MyFunctions $readModel,
    ) {}
}
