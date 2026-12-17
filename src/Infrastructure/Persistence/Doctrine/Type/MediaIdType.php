<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Media\MediaId;

/**
 * @extends AbstractIdentifierType<MediaId>
 */
final class MediaIdType extends AbstractIdentifierType
{
    protected function create(string $value): MediaId
    {
        return MediaId::make($value);
    }
}
