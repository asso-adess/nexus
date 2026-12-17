<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Publication\ContentBlocks;
use Doctrine\DBAL\Platforms\AbstractPlatform;

/**
 * The blocks of an article's content, as JSON in a TEXT column.
 *
 * @extends AbstractStringValueType<ContentBlocks>
 */
final class ContentBlocksType extends AbstractStringValueType
{
    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getClobTypeDeclarationSQL($column);
    }

    protected function fromString(string $value): ContentBlocks
    {
        return ContentBlocks::fromString($value);
    }

    protected function valueClass(): string
    {
        return ContentBlocks::class;
    }
}
