<?php

declare(strict_types=1);

namespace App\Domain\Port\Mailer;

use App\Domain\ReadModel\Notification\NotificationDetails;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Shared\LanguageCode;

/**
 * Sends the periodic digest of unread notifications, in the member's language.
 */
interface DigestMailerInterface
{
    /**
     * @param non-empty-list<NotificationDetails> $notifications
     */
    public function sendDigest(EmailAddress $to, string $name, LanguageCode $language, array $notifications): void;
}
