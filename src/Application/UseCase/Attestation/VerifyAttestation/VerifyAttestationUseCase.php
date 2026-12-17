<?php

declare(strict_types=1);

namespace App\Application\UseCase\Attestation\VerifyAttestation;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Attestation\AttestationNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Repository\AttestationRepositoryInterface;
use App\Domain\ReadModel\Attestation\AttestationDetails;
use App\Domain\ValueObject\Attestation\VerificationCode;

/**
 * Public: anyone holding a verification code checks what the attestation certifies.
 *
 * @implements UseCaseInterface<VerifyAttestationRequest, VerifyAttestationResponse>
 */
final readonly class VerifyAttestationUseCase implements UseCaseInterface
{
    public function __construct(
        private AttestationRepositoryInterface $attestations,
    ) {}

    /**
     * @param VerifyAttestationRequest $request
     *
     * @throws AttestationNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): VerifyAttestationResponse
    {
        try {
            $code = new VerificationCode($request->code);
        } catch (InvalidValueException) {
            throw AttestationNotFoundException::withCode();
        }

        return new VerifyAttestationResponse(AttestationDetails::of($this->attestations->getByCode($code)));
    }
}
