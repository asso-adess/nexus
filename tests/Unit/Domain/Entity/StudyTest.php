<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Study;
use App\Domain\Exception\Study\InvalidStudyException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;
use App\Domain\ValueObject\Study\StudyId;
use App\Domain\ValueObject\Study\StudyStatus;
use PHPUnit\Framework\TestCase;

final class StudyTest extends TestCase
{
    public function testAStudyNeedsAnAnalysisBeforeReviewAndIsNotReviewedByItsLead(): void
    {
        $study = self::study();
        self::assertSame(StudyStatus::Draft, $study->status());
        try {
            $study->assertSubmittable();
            self::fail('A study without analysis cannot be submitted.');
        } catch (InvalidStudyException) {
        }
        $study->writeAnalysis(new Text('Les distributions du soir touchent plus de familles.'), new \DateTimeImmutable());
        $study->assertSubmittable();
        $study->assertReviewableBy(AccountId::make('reviewer'));

        $this->expectException(InvalidStudyException::class);
        $study->assertReviewableBy(AccountId::make('lead'));
    }

    public function testOnlyADraftAnalysisCanBeRewritten(): void
    {
        $study = self::study();
        $study->setStatus(StudyStatus::InReview);
        $this->expectException(InvalidStudyException::class);
        $study->writeAnalysis(new Text('Trop tard'), new \DateTimeImmutable());
    }

    public function testAPublishedStudyPointsToItsKnowledgeArticle(): void
    {
        $study = self::study();
        $study->publishedAs(KnowledgeArticleId::make('article'), new \DateTimeImmutable('2026-12-02'));
        self::assertSame('article', $study->articleId()?->value());
        self::assertEquals(new \DateTimeImmutable('2026-12-02'), $study->updatedAt());
    }

    private static function study(): Study
    {
        return new Study(StudyId::make('s'), StructureId::make('st'), AccountId::make('lead'), new Label('Précarité alimentaire'), new Text('Qui ne vient plus aux distributions ?'), new \DateTimeImmutable('2026-12-01'));
    }
}
