<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\UseCase\Publication;

use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Publication\PublicSites;
use App\Application\UseCase\Publication\GetPublicArticle\GetPublicArticleRequest;
use App\Application\UseCase\Publication\GetPublicArticle\GetPublicArticleUseCase;
use App\Domain\Entity\Account;
use App\Domain\Entity\Publication;
use App\Domain\Entity\Structure;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\SiteNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Media\MediaStorageInterface;
use App\Domain\Port\Repository\BlogCategoryRepositoryInterface;
use App\Domain\Port\Repository\MediaRepositoryInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Account\PasswordHash;
use App\Domain\ValueObject\Publication\ContentBlocks;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\LanguageList;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureCode;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class GetPublicArticleUseCaseTest extends TestCase
{
    public function testAPublishedArticleIsFoundByItsAddressOnItsSite(): void
    {
        $structure = self::structure();
        $article = Publication::write(PublicationId::make('p'), $structure, new LanguageCode('nl'), new Label('Nieuws'), new Slug('nieuws'), ContentBlocks::fromPlainText('Tekst'), AccountId::make('a'), new \DateTimeImmutable());
        $publications = $this->createMock(PublicationRepositoryInterface::class);
        $publications->expects(self::once())->method('getPublishedBySlug')
            ->with($structure->id(), new LanguageCode('nl'), new Slug('nieuws'), new \DateTimeImmutable('2026-12-01'))
            ->willReturn($article);

        $page = $this->useCase($publications)->execute(new GetPublicArticleRequest('ADESS-BE', 'nl', 'nieuws'))->readModel;

        self::assertSame('nieuws', $page->article->slug);
        self::assertSame('Ada Auteur', $page->article->authorName);
        self::assertSame(['ADESS-BE', 'nl', ['fr', 'nl']], [$page->site->structureCode, $page->site->language, $page->site->languages]);
    }

    public function testAMalformedAddressIsNotFound(): void
    {
        $this->expectException(PublicationNotFoundException::class);
        $this->useCase($this->createStub(PublicationRepositoryInterface::class))->execute(new GetPublicArticleRequest('ADESS-BE', 'nl', 'Not A Slug'));
    }

    public function testALanguageTheSiteDoesNotOfferIsNotFound(): void
    {
        $this->expectException(SiteNotFoundException::class);
        $this->useCase($this->createStub(PublicationRepositoryInterface::class))->execute(new GetPublicArticleRequest('ADESS-BE', 'en', 'news'));
    }

    private function useCase(PublicationRepositoryInterface $publications): GetPublicArticleUseCase
    {
        $structures = $this->createStub(StructureRepositoryInterface::class);
        $structures->method('getByCode')->willReturn(self::structure());
        $accounts = $this->createStub(AccountRepositoryInterface::class);
        $accounts->method('get')->willReturn(Account::register(AccountId::make('a'), new EmailAddress('a@adess.test'), new Label('Ada Auteur'), new PasswordHash('h'), new LanguageCode('fr'), new \DateTimeImmutable()));

        return new GetPublicArticleUseCase(new PublicSites($structures), $publications, new PublicationViews($accounts, $this->createStub(BlogCategoryRepositoryInterface::class), $this->createStub(MediaRepositoryInterface::class), $this->createStub(MediaStorageInterface::class)), self::clock());
    }

    private static function clock(): ClockInterface
    {
        $clock = self::createStub(ClockInterface::class);
        $clock->method('now')->willReturn(new \DateTimeImmutable('2026-12-01'));

        return $clock;
    }

    private static function structure(): Structure
    {
        return Structure::international(StructureId::make('s'), new StructureCode('ADESS-BE'), new Label('ADESS Belgique'), new LanguageList(['fr', 'nl']), new \DateTimeImmutable());
    }
}
