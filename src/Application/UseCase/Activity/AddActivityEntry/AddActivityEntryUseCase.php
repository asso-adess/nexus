<?php

declare(strict_types=1);

namespace App\Application\UseCase\Activity\AddActivityEntry;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\ActivityLogEntry;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\ActivityLogRepositoryInterface;
use App\Domain\ReadModel\Activity\ActivityLogEntryDetails;
use App\Domain\ValueObject\Activity\ActivityLogEntryId;
use App\Domain\ValueObject\Contribution\Duration;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\Label;

/**
 * A member writes a personal entry in their activity log.
 *
 * @implements UseCaseInterface<AddActivityEntryRequest, AddActivityEntryResponse>
 */
final readonly class AddActivityEntryUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ActivityLogRepositoryInterface $activityLog,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param AddActivityEntryRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): AddActivityEntryResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $entry = ActivityLogEntry::personal(
            ActivityLogEntryId::make($this->idGenerator->generate()),
            $actor->id(),
            new Day($request->day),
            new Label($request->title),
            null === $request->minutes ? null : new Duration($request->minutes),
            $this->clock->now(),
        );
        $this->activityLog->save($entry);

        return new AddActivityEntryResponse(ActivityLogEntryDetails::of($entry));
    }
}
