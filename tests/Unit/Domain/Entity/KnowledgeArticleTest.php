<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Knowledge\InvalidArticleDecisionException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Knowledge\ArticleDecisionKind;
use App\Domain\ValueObject\Knowledge\ArticleStatus;
use App\Domain\ValueObject\Knowledge\DiffusionLevel;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class KnowledgeArticleTest extends TestCase
{
    public function testValidatingTheContentDoesNotDiffuseItOutsideItsStructure(): void
    {
        $article = self::article(DiffusionLevel::Members);
        self::assertNull($article->effectiveLevel(), 'A draft is not diffused.');
        $article->setStatus(ArticleStatus::Validated);
        self::assertSame(DiffusionLevel::Structure, $article->effectiveLevel());

        $article->decide(ArticleDecisionKind::DiffusionAuthorised, new \DateTimeImmutable());
        self::assertSame(DiffusionLevel::Members, $article->effectiveLevel());
        self::assertSame(DiffusionLevel::Members, $article->authorisedLevel());

        $article->decide(ArticleDecisionKind::DiffusionWithdrawn, new \DateTimeImmutable());
        self::assertSame(DiffusionLevel::Structure, $article->effectiveLevel());
        self::assertNull($article->authorisedLevel());
    }

    public function testArticlesKeptInsideTheirStructureNeedNoAuthorisation(): void
    {
        foreach ([DiffusionLevel::Structure, DiffusionLevel::Restricted] as $level) {
            $article = self::article($level);
            $article->setStatus(ArticleStatus::Validated);
            self::assertSame($level, $article->effectiveLevel());
            try {
                $article->decide(ArticleDecisionKind::DiffusionAuthorised, new \DateTimeImmutable());
                self::fail('An article kept inside its structure is not authorised for diffusion.');
            } catch (InvalidArticleDecisionException) {
            }
        }
    }

    public function testOnlyAValidatedArticleIsAuthorisedAndNoDecisionIsTakenTwice(): void
    {
        $article = self::article(DiffusionLevel::Public);
        try {
            $article->decide(ArticleDecisionKind::DiffusionAuthorised, new \DateTimeImmutable());
            self::fail('A draft is not authorised for diffusion.');
        } catch (InvalidArticleDecisionException) {
        }
        $article->setStatus(ArticleStatus::Validated);
        $article->decide(ArticleDecisionKind::DiffusionAuthorised, new \DateTimeImmutable());
        $this->expectException(InvalidArticleDecisionException::class);
        $article->decide(ArticleDecisionKind::DiffusionAuthorised, new \DateTimeImmutable());
    }

    public function testAnAiReceivesOnlyAPublicArticleWhoseProcessingWasAllowed(): void
    {
        $article = self::article(DiffusionLevel::Public);
        self::assertFalse($article->mayBeProcessedByAi(), 'Being public is not enough.');
        $article->decide(ArticleDecisionKind::AiProcessingAllowed, new \DateTimeImmutable());
        self::assertTrue($article->mayBeProcessedByAi());

        $article->rewrite(new Label('Fiche'), new Text('Contenu'), DiffusionLevel::Members, new \DateTimeImmutable());
        self::assertFalse($article->mayBeProcessedByAi(), 'The permission does not survive a change of level.');
        self::assertFalse($article->isAiProcessingAllowed());
        try {
            $article->decide(ArticleDecisionKind::AiProcessingAllowed, new \DateTimeImmutable());
            self::fail('Only a public article may be processed by an AI.');
        } catch (InvalidArticleDecisionException) {
        }
    }

    public function testChangingTheLevelCancelsTheDiffusionAuthorisation(): void
    {
        $article = self::article(DiffusionLevel::Members);
        $article->setStatus(ArticleStatus::Validated);
        $article->decide(ArticleDecisionKind::DiffusionAuthorised, new \DateTimeImmutable());
        $article->setStatus(ArticleStatus::Draft);
        $article->rewrite(new Label('Fiche'), new Text('Contenu'), DiffusionLevel::Public, new \DateTimeImmutable());
        $article->setStatus(ArticleStatus::Validated);
        self::assertNull($article->authorisedLevel());
        self::assertSame(DiffusionLevel::Structure, $article->effectiveLevel(), 'An authorisation for the network does not cover the public.');
    }

    public function testUnknownDecisionsAreRejected(): void
    {
        self::assertSame(ArticleDecisionKind::AiProcessingForbidden, ArticleDecisionKind::fromRequest('forbid_ai'));
        $this->expectException(InvalidValueException::class);
        ArticleDecisionKind::fromRequest('publish_everywhere');
    }

    private static function article(DiffusionLevel $level): KnowledgeArticle
    {
        return new KnowledgeArticle(KnowledgeArticleId::make('01a25b99-1da7-796a-a359-736cf3c0a92c'), StructureId::make('01a25b99-1d0a-7a10-ae36-c893b5984a7f'), AccountId::make('01a25b99-1d20-7c01-a735-97b6a74df8cc'), new Label('Fiche'), new Text('Contenu'), $level, new \DateTimeImmutable());
    }
}
