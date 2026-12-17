<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Membership\MembershipApplicationId;

/**
 * @extends AbstractIdentifierType<MembershipApplicationId>
 */
final class MembershipApplicationIdType extends AbstractIdentifierType
{
    protected function create(string $value): MembershipApplicationId
    {
        return MembershipApplicationId::make($value);
    }
}
