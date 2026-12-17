<?php

declare(strict_types=1);

namespace App\Application\UseCase\Structure\GetStructure;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Structure\StructureDetails;
use App\Domain\ValueObject\Structure\StructureCode;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * @implements UseCaseInterface<GetStructureRequest, GetStructureResponse>
 */
final readonly class GetStructureUseCase implements UseCaseInterface
{
    public function __construct(
        private StructureRepositoryInterface $structures,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param GetStructureRequest $request
     *
     * @throws StructureNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetStructureResponse
    {
        try {
            $structure = $request->byCode
                ? $this->structures->getByCode(new StructureCode($request->idOrCode))
                : $this->structures->get(StructureId::make($request->idOrCode, $this->idValidator));
        } catch (InvalidValueException) {
            // A malformed id or code cannot match any structure.
            throw StructureNotFoundException::withId($request->idOrCode);
        }

        return new GetStructureResponse(StructureDetails::fromStructure($structure));
    }
}
