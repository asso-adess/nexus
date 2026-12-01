<?php

declare(strict_types=1);

namespace App\Application\UseCase\Attestation\ListStructureAttestations;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Security\HabilitationPresenter;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\AttestationRepositoryInterface;
use App\Domain\Port\Repository\HabilitationRepositoryInterface;
use App\Domain\ReadModel\Attestation\AttestationDetails;
use App\Domain\ReadModel\Attestation\StructureAttestations;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Administrators: attestations issued by the structure and its members.
 *
 * @implements UseCaseInterface<ListStructureAttestationsRequest, ListStructureAttestationsResponse>
 */
final readonly class ListStructureAttestationsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private AttestationRepositoryInterface $attestations,
        private HabilitationRepositoryInterface $habilitations,
        private HabilitationPresenter $presenter,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ListStructureAttestationsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListStructureAttestationsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structureId = StructureId::make($request->structureId, $this->idValidator);
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structureId, HabilitationRole::Admin);

        return new ListStructureAttestationsResponse(new StructureAttestations(
            array_map(AttestationDetails::of(...), $this->attestations->ofStructure($structureId)),
            $this->presenter->presentAll($this->habilitations->ofStructure($structureId)),
        ));
    }
}
