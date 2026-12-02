<?php

declare(strict_types=1);

namespace App\Application\UseCase\Structure\ListStructures;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Structure;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Structure\StructureDetails;

/**
 * The whole network: public information (codes, names, countries, languages).
 *
 * @implements UseCaseInterface<ListStructuresRequest, ListStructuresResponse>
 */
final readonly class ListStructuresUseCase implements UseCaseInterface
{
    public function __construct(
        private StructureRepositoryInterface $structures,
    ) {}

    /**
     * @param ListStructuresRequest $request
     */
    public function execute(UseCaseRequestInterface $request): ListStructuresResponse
    {
        return new ListStructuresResponse(array_map(
            static fn (Structure $structure): StructureDetails => StructureDetails::fromStructure($structure),
            $this->structures->all(),
        ));
    }
}
