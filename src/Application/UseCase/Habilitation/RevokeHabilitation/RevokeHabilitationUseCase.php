<?php

declare(strict_types=1);

namespace App\Application\UseCase\Habilitation\RevokeHabilitation;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Habilitation\HabilitationNotFoundException;
use App\Domain\Exception\Habilitation\InvalidHabilitationException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\HabilitationRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * An administrator of the structure removes a habilitation; a structure always keeps one administrator.
 *
 * @implements UseCaseInterface<RevokeHabilitationRequest, RevokeHabilitationResponse>
 */
final readonly class RevokeHabilitationUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private HabilitationRepositoryInterface $habilitations,
    ) {}

    /**
     * @param RevokeHabilitationRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws HabilitationNotFoundException
     * @throws InvalidHabilitationException
     */
    public function execute(UseCaseRequestInterface $request): RevokeHabilitationResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $habilitation = $this->habilitations->get(HabilitationId::make($request->habilitationId));
        } catch (InvalidValueException) {
            throw HabilitationNotFoundException::withId($request->habilitationId);
        }
        $this->accessControl->require($actor, $habilitation->structureId(), HabilitationRole::Admin);
        if (HabilitationRole::Admin === $habilitation->role() && 1 === \count($this->habilitations->accountsWithRole($habilitation->structureId(), HabilitationRole::Admin))) {
            throw InvalidHabilitationException::lastAdministrator();
        }
        $this->habilitations->remove($habilitation);

        return new RevokeHabilitationResponse();
    }
}
