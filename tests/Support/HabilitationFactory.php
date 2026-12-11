<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Domain\Entity\Habilitation;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\HabilitationRepositoryInterface;
use App\Domain\ValueObject\Habilitation\HabilitationId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Structure\StructureId;
use Symfony\Component\Uid\Uuid;

/**
 * Gives an account a role in a structure, without going through an administrator.
 */
final readonly class HabilitationFactory
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
        private HabilitationRepositoryInterface $habilitations,
    ) {}

    public function grant(string $email, string $structureId, string $role): string
    {
        $account = $this->accounts->findByEmail(new EmailAddress($email)) ?? throw new \LogicException('Unknown account.');
        $id = Uuid::v7()->toRfc4122();
        $this->habilitations->save(new Habilitation(HabilitationId::make($id), $account->id(), StructureId::make($structureId), HabilitationRole::from($role), $account->id(), new \DateTimeImmutable()));

        return $id;
    }
}
