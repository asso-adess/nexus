<?php

declare(strict_types=1);

namespace App\Application\UseCase\Contribution\ListMyContributions;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Contribution\MyContributions;

final readonly class ListMyContributionsResponse implements UseCaseResponseInterface
{
    public function __construct(
        public MyContributions $readModel,
    ) {}
}
