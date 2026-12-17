<?php

declare(strict_types=1);

namespace App\Infrastructure\Event\Symfony\Listener;

use App\Application\UseCase\Notification\Notify\NotifyRequest;
use App\Application\UseCase\Notification\Notify\NotifyUseCase;
use App\Domain\Event\Account\AccountReviewed;
use App\Domain\Event\Contribution\ContributionValidated;
use App\Domain\Event\Membership\MembershipApplicationDecided;
use App\Domain\Event\Mission\VolunteerAssigned;
use App\Domain\Exception\DomainException;
use App\Domain\Port\Repository\MissionRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Mission\MissionId;
use App\Domain\ValueObject\Notification\NotificationType;
use App\Domain\ValueObject\Structure\StructureId;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Turns the domain events that concern a member into in-app notifications.
 */
final readonly class NotifyMembersListener
{
    public function __construct(
        private NotifyUseCase $notify,
        private MissionRepositoryInterface $missions,
        private StructureRepositoryInterface $structures,
    ) {}

    /**
     * @throws DomainException
     */
    #[AsEventListener]
    public function onAccountReviewed(AccountReviewed $event): void
    {
        if ('active' === $event->status && 'validate' === $event->transition) {
            $this->send($event->accountId, NotificationType::AccountValidated, '');
        }
    }

    /**
     * @throws DomainException
     */
    #[AsEventListener]
    public function onMembershipDecided(MembershipApplicationDecided $event): void
    {
        $structure = $this->structures->get(StructureId::make($event->structureId))->name()->value();
        $this->send($event->accountId, $event->accepted ? NotificationType::MembershipAccepted : NotificationType::MembershipRejected, $structure);
    }

    /**
     * @throws DomainException
     */
    #[AsEventListener]
    public function onVolunteerAssigned(VolunteerAssigned $event): void
    {
        $this->send($event->accountId, NotificationType::MissionAssigned, $event->missionTitle);
    }

    /**
     * @throws DomainException
     */
    #[AsEventListener]
    public function onContributionValidated(ContributionValidated $event): void
    {
        $this->send($event->accountId, NotificationType::ContributionValidated, $this->missions->get(MissionId::make($event->missionId))->title()->value());
    }

    /**
     * @throws DomainException
     */
    private function send(string $accountId, NotificationType $type, string $subject): void
    {
        $this->notify->execute(new NotifyRequest($accountId, $type->value, $subject));
    }
}
