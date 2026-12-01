<?php

declare(strict_types=1);

namespace App\Application\Service\Exercise;

use App\Application\Service\Security\AccessControl;
use App\Domain\Entity\Account;
use App\Domain\Entity\Exercise;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Exercise\ExerciseNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\ExerciseRepositoryInterface;
use App\Domain\ReadModel\Exercise\ExerciseDetails;
use App\Domain\ReadModel\Exercise\ExerciseParticipantView;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * Loads an exercise for an actor of its structure, and presents it.
 */
final readonly class ExerciseAccess
{
    public function __construct(
        private ExerciseRepositoryInterface $exercises,
        private AccountRepositoryInterface $accounts,
        private AccessControl $accessControl,
    ) {}

    /**
     * @throws ExerciseNotFoundException
     * @throws ActionNotAllowedException
     */
    public function load(Account $actor, string $exerciseId, HabilitationRole $role = HabilitationRole::Member): Exercise
    {
        try {
            $exercise = $this->exercises->get(ExerciseId::make($exerciseId));
        } catch (InvalidValueException) {
            throw ExerciseNotFoundException::withId($exerciseId);
        }
        $this->accessControl->require($actor, $exercise->structureId(), $role);

        return $exercise;
    }

    /**
     * @throws AccountNotFoundException
     */
    public function present(Account $actor, Exercise $exercise): ExerciseDetails
    {
        $participants = [];
        $registered = false;
        foreach ($this->exercises->participantsOf($exercise->id()) as $participant) {
            $registered = $registered || $participant->accountId()->equals($actor->id());
            $participants[] = new ExerciseParticipantView($participant->accountId()->value(), $this->accounts->get($participant->accountId())->displayName()->value(), $participant->registeredAt());
        }

        return new ExerciseDetails(
            $exercise->id()->value(),
            $exercise->structureId()->value(),
            $exercise->title()->value(),
            $exercise->scenario()->value(),
            $exercise->scheduledOn()->value(),
            $exercise->status()->value,
            $participants,
            $registered,
            $this->accessControl->has($actor, $exercise->structureId(), HabilitationRole::Coordinator),
        );
    }
}
