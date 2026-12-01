<?php

declare(strict_types=1);

namespace App\Application\UseCase\Membership\ApplyForMembership;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\MembershipApplication;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Membership\MembershipApplicationAlreadyExistsException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\MembershipApplicationRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Membership\MembershipApplicationDetails;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Membership\MembershipApplicationId;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * An active account asks to join a structure.
 *
 * @implements UseCaseInterface<ApplyForMembershipRequest, ApplyForMembershipResponse>
 */
final readonly class ApplyForMembershipUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private MembershipApplicationRepositoryInterface $applications,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param ApplyForMembershipRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws MembershipApplicationAlreadyExistsException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): ApplyForMembershipResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        if (!$actor->isPlatformAdmin() && $this->accessControl->has($actor, $structure->id(), HabilitationRole::Member)) {
            throw MembershipApplicationAlreadyExistsException::alreadyMember();
        }
        if (null !== $this->applications->findPending($actor->id(), $structure->id())) {
            throw MembershipApplicationAlreadyExistsException::pending();
        }

        $application = new MembershipApplication(MembershipApplicationId::make($this->idGenerator->generate()), $actor->id(), $structure->id(), new Text($request->motivation, 2000), $this->clock->now());
        $this->applications->save($application);

        return new ApplyForMembershipResponse(MembershipApplicationDetails::of($application, $actor));
    }
}
