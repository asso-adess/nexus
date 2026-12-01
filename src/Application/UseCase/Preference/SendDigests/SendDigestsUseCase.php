<?php

declare(strict_types=1);

namespace App\Application\UseCase\Preference\SendDigests;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Notification;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Mailer\DigestMailerInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\NotificationRepositoryInterface;
use App\Domain\Port\Repository\PreferencesRepositoryInterface;
use App\Domain\ReadModel\Notification\NotificationDetails;
use App\Domain\ReadModel\Preference\RunReport;
use App\Domain\ValueObject\Account\AccountStatus;

/**
 * Scheduled: emails each active member whose digest is due (frequency reached, outside their
 * quiet hours) the notifications they have not read yet. Nothing is sent when there is nothing new.
 *
 * @implements UseCaseInterface<SendDigestsRequest, SendDigestsResponse>
 */
final readonly class SendDigestsUseCase implements UseCaseInterface
{
    private const int BATCH = 10000;

    public function __construct(
        private AccountRepositoryInterface $accounts,
        private PreferencesRepositoryInterface $preferences,
        private NotificationRepositoryInterface $notifications,
        private DigestMailerInterface $mailer,
        private ClockInterface $clock,
    ) {}

    /**
     * @param SendDigestsRequest $request
     */
    public function execute(UseCaseRequestInterface $request): SendDigestsResponse
    {
        $now = $this->clock->now();
        $sent = 0;
        foreach ($this->accounts->search(AccountStatus::Active, null, self::BATCH) as $account) {
            $preferences = $this->preferences->of($account->id());
            if (!$preferences->isDigestDue($now)) {
                continue;
            }
            $unread = $this->notifications->unreadOf($account->id());
            if ([] === $unread) {
                continue;
            }
            $this->mailer->sendDigest($account->email(), $account->displayName()->value(), $account->preferredLanguage(), array_map(
                static fn (Notification $notification): NotificationDetails => NotificationDetails::of($notification),
                $unread,
            ));
            $preferences->digestSent($now);
            $this->preferences->save($preferences);
            ++$sent;
        }

        return new SendDigestsResponse(new RunReport($sent));
    }
}
