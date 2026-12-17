<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Notification;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Notification\NotificationId;
use App\Domain\ValueObject\Notification\NotificationType;
use PHPUnit\Framework\TestCase;

final class NotificationTest extends TestCase
{
    public function testItIsReadOnceAndBelongsToItsRecipient(): void
    {
        $notification = new Notification(NotificationId::make('1'), AccountId::make('lea'), NotificationType::MissionAssigned, '  Accueil  ', new \DateTimeImmutable());
        self::assertSame('Accueil', $notification->subject());
        self::assertFalse($notification->isRead());

        $notification->markRead(new \DateTimeImmutable('2026-12-01'));
        $notification->markRead(new \DateTimeImmutable('2026-12-02'));
        self::assertSame('2026-12-01', $notification->readAt()?->format('Y-m-d'));
        self::assertTrue($notification->belongsTo(AccountId::make('lea')));
        self::assertFalse($notification->belongsTo(AccountId::make('bob')));
    }
}
