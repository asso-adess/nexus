<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Attestation\VerificationCode;
use App\Infrastructure\Identity\Php\RandomVerificationCodeGenerator;
use PHPUnit\Framework\TestCase;

final class VerificationCodeTest extends TestCase
{
    public function testItNormalisesCase(): void
    {
        self::assertSame('K7QX-2MPA-9TRZ', new VerificationCode(' k7qx-2mpa-9trz ')->value());
    }

    public function testAmbiguousCharactersAreRejected(): void
    {
        $this->expectException(InvalidValueException::class);
        new VerificationCode('K7QX-2MPA-9TR0');
    }

    public function testGeneratedCodesAreValidAndDistinct(): void
    {
        $generator = new RandomVerificationCodeGenerator();
        $codes = array_map(static fn (): string => $generator->generate()->value(), range(1, 50));

        self::assertCount(50, array_unique($codes));
    }
}
