<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Exercise;
use App\Domain\Exception\Exercise\ExerciseClosedException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Exercise\ExerciseParticipantId;
use App\Domain\ValueObject\Exercise\ExerciseStatus;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class ExerciseTest extends TestCase
{
    public function testMembersRegisterUntilTheExerciseIsFinished(): void
    {
        $exercise = new Exercise(ExerciseId::make('e'), StructureId::make('s'), new Label('Crue'), new Text('Montée des eaux'), new Day('2027-01-15'), AccountId::make('coord'), new \DateTimeImmutable());
        self::assertSame(ExerciseStatus::Planned, $exercise->status());

        $participant = $exercise->register(ExerciseParticipantId::make('p'), AccountId::make('lea'), new \DateTimeImmutable());
        self::assertSame('lea', $participant->accountId()->value());
        self::assertSame('e', $participant->exerciseId()->value());

        $exercise->setStatus(ExerciseStatus::Finished);
        $this->expectException(ExerciseClosedException::class);
        $exercise->register(ExerciseParticipantId::make('q'), AccountId::make('bob'), new \DateTimeImmutable());
    }
}
