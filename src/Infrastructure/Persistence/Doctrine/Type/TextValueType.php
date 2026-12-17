<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Shared\Text;

/**
 * @extends AbstractStringValueType<Text>
 */
final class TextValueType extends AbstractStringValueType
{
    public function getSQLDeclaration(array $column, \Doctrine\DBAL\Platforms\AbstractPlatform $platform): string
    {
        return $platform->getClobTypeDeclarationSQL($column);
    }

    protected function fromString(string $value): Text
    {
        return new Text($value);
    }

    protected function valueClass(): string
    {
        return Text::class;
    }
}
