<?php

declare(strict_types=1);

namespace App\Application\UseCase\Attestation\ListMyAttestations;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\AttestationRepositoryInterface;
use App\Domain\ReadModel\Attestation\AttestationDetails;

/**
 * @implements UseCaseInterface<ListMyAttestationsRequest, ListMyAttestationsResponse>
 */
final readonly class ListMyAttestationsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private AttestationRepositoryInterface $attestations,
    ) {}

    /**
     * @param ListMyAttestationsRequest $request
     *
     * @throws ActionNotAllowedException
     */
    public function execute(UseCaseRequestInterface $request): ListMyAttestationsResponse
    {
        return new ListMyAttestationsResponse(array_map(AttestationDetails::of(...), $this->attestations->ofAccount($this->accessControl->actor($request->actorId)->id())));
    }
}
