<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Exercise;
use App\Domain\Exception\Exercise\ExerciseClosedException;
use App\Domain\Exception\Exercise\LessonAlreadyCapitalisedException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Exercise\ExerciseId;
use App\Domain\ValueObject\Exercise\ExerciseParticipantId;
use App\Domain\ValueObject\Exercise\ExerciseStatus;
use App\Domain\ValueObject\Exercise\InjectId;
use App\Domain\ValueObject\Exercise\InjectOffset;
use App\Domain\ValueObject\Exercise\LessonId;
use App\Domain\ValueObject\Exercise\LessonKind;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class ExerciseTest extends TestCase
{
    public function testInjectsAreReleasedOnlyOnceWhileTheExerciseRuns(): void
    {
        $exercise = self::exercise();
        $inject = $exercise->scheduleInject(InjectId::make('i'), new Label('Appel du maire'), new Text('Demande de renfort'), new InjectOffset(75));
        self::assertSame('T+01:15', $inject->offset()->label());
        try {
            $exercise->release($inject, new \DateTimeImmutable());
            self::fail('A planned exercise does not release injects.');
        } catch (ExerciseClosedException) {
        }

        $exercise->setStatus(ExerciseStatus::Running);
        $exercise->recordConduct($start = new \DateTimeImmutable('2027-01-15 09:00'));
        $exercise->release($inject, new \DateTimeImmutable('2027-01-15 10:15'));
        self::assertTrue($inject->isReleased());
        self::assertEquals($start, $exercise->startedAt());

        $this->expectException(ExerciseClosedException::class);
        $exercise->release($inject, new \DateTimeImmutable());
    }

    public function testLessonsAreLearntOnceFinishedAndCapitalisedOnce(): void
    {
        $exercise = self::exercise();
        try {
            $exercise->learn(LessonId::make('l'), LessonKind::Strength, new Text('Bonne coordination'), AccountId::make('coord'), new \DateTimeImmutable());
            self::fail('A planned exercise has no lesson yet.');
        } catch (ExerciseClosedException) {
        }
        $exercise->setStatus(ExerciseStatus::Finished);
        $lesson = $exercise->learn(LessonId::make('l'), LessonKind::Strength, new Text('Bonne coordination'), AccountId::make('coord'), new \DateTimeImmutable());
        $lesson->capitaliseAs(KnowledgeArticleId::make('a'));
        self::assertSame('a', $lesson->articleId()?->value());

        $this->expectException(LessonAlreadyCapitalisedException::class);
        $lesson->capitaliseAs(KnowledgeArticleId::make('b'));
    }

    public function testAnInjectOffsetStaysWithinAWeek(): void
    {
        $this->expectException(InvalidValueException::class);
        new InjectOffset(-1);
    }

    private static function exercise(): Exercise
    {
        return new Exercise(ExerciseId::make('e'), StructureId::make('s'), new Label('Crue'), new Text('Montée des eaux'), new Day('2027-01-15'), AccountId::make('coord'), new \DateTimeImmutable());
    }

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
