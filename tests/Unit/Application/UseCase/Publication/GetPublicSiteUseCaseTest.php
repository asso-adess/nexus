<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\UseCase\Publication;

use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Publication\PublicSites;
use App\Application\UseCase\Publication\GetPublicSite\GetPublicSiteRequest;
use App\Application\UseCase\Publication\GetPublicSite\GetPublicSiteUseCase;
use App\Domain\Entity\BlogCategory;
use App\Domain\Entity\Structure;
use App\Domain\Exception\Blog\BlogCategoryNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Media\MediaStorageInterface;
use App\Domain\Port\Repository\BlogCategoryRepositoryInterface;
use App\Domain\Port\Repository\MediaRepositoryInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Publication\PublicationFilter;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageList;
use App\Domain\ValueObject\Shared\LocalizedLabels;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureCode;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class GetPublicSiteUseCaseTest extends TestCase
{
    public function testTheSiteIsNarrowedToACategoryNamedInItsLanguage(): void
    {
        $category = BlogCategory::create(BlogCategoryId::make('c'), self::structure(), new Slug('prevention'), new LocalizedLabels(['fr' => 'Prévention', 'nl' => 'Preventie']), new \DateTimeImmutable());
        $categories = $this->createStub(BlogCategoryRepositoryInterface::class);
        $categories->method('getBySlug')->willReturn($category);
        $categories->method('ofStructure')->willReturn([$category]);
        $publications = $this->createMock(PublicationRepositoryInterface::class);
        $publications->expects(self::once())->method('published')
            ->with(self::anything(), self::anything(), self::anything(), new PublicationFilter(categoryId: BlogCategoryId::make('c')))
            ->willReturn([]);

        $site = $this->useCase($publications, $categories)->execute(new GetPublicSiteRequest('ADESS-BE', 'nl', category: 'prevention'))->readModel;

        self::assertSame(['category', 'Preventie'], [$site->filter, $site->filterLabel]);
        self::assertSame('Preventie', $site->categories[0]->name);
    }

    public function testATagNarrowsTheSiteAndAMalformedOneIsNotFound(): void
    {
        $publications = $this->createMock(PublicationRepositoryInterface::class);
        $publications->expects(self::once())->method('published')
            ->with(self::anything(), self::anything(), self::anything(), new PublicationFilter(tag: new Slug('ecole')))
            ->willReturn([]);
        $useCase = $this->useCase($publications, $this->createStub(BlogCategoryRepositoryInterface::class));

        self::assertSame('tag', $useCase->execute(new GetPublicSiteRequest('ADESS-BE', 'fr', tag: 'ecole'))->readModel->filter);
        $this->expectException(BlogCategoryNotFoundException::class);
        $useCase->execute(new GetPublicSiteRequest('ADESS-BE', 'fr', tag: 'Not A Tag'));
    }

    private function useCase(PublicationRepositoryInterface $publications, BlogCategoryRepositoryInterface $categories): GetPublicSiteUseCase
    {
        $structures = $this->createStub(StructureRepositoryInterface::class);
        $structures->method('getByCode')->willReturn(self::structure());
        $accounts = $this->createStub(AccountRepositoryInterface::class);

        return new GetPublicSiteUseCase(new PublicSites($structures), $publications, $categories, $accounts, new PublicationViews($accounts, $categories, $this->createStub(MediaRepositoryInterface::class), $this->createStub(MediaStorageInterface::class)), $this->createStub(IdValidatorInterface::class), $this->createStub(ClockInterface::class));
    }

    private static function structure(): Structure
    {
        return Structure::international(StructureId::make('s'), new StructureCode('ADESS-BE'), new Label('ADESS Belgique'), new LanguageList(['fr', 'nl']), new \DateTimeImmutable());
    }
}
