<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetPublicSite;

use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Publication\PublicSites;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\BlogCategory;
use App\Domain\Entity\Structure;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Blog\BlogCategoryNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Publication\SiteNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\BlogCategoryRepositoryInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\ReadModel\Publication\BlogCategoryView;
use App\Domain\ReadModel\Publication\PublicSite;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Publication\PublicationFilter;
use App\Domain\ValueObject\Publication\SearchQuery;
use App\Domain\ValueObject\Shared\Page;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\Slug;

/**
 * The public site of a structure in one of its languages (anyone), possibly narrowed to a category,
 * a tag or an author; 404 for another language or an unknown category or author.
 *
 * @implements UseCaseInterface<GetPublicSiteRequest, GetPublicSiteResponse>
 */
final readonly class GetPublicSiteUseCase implements UseCaseInterface
{
    public function __construct(
        private PublicSites $sites,
        private PublicationRepositoryInterface $publications,
        private BlogCategoryRepositoryInterface $categories,
        private AccountRepositoryInterface $accounts,
        private PublicationViews $views,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param GetPublicSiteRequest $request
     *
     * @throws SiteNotFoundException
     * @throws BlogCategoryNotFoundException
     * @throws AccountNotFoundException
     * @throws InvalidValueException when the search or the page is not valid
     */
    public function execute(UseCaseRequestInterface $request): GetPublicSiteResponse
    {
        [$structure, $language] = $this->sites->find($request->structureCode, $request->language);
        [$filter, $type, $label] = $this->filter($structure, $language, $request);
        $query = null === $request->query || '' === trim($request->query) ? null : new SearchQuery($request->query);
        $filter = $filter->searching($query);
        $page = new Page($request->page, $request->perPage);
        $now = $this->clock->now();
        $total = $this->publications->countPublished($structure->id(), $language, $now, $filter);

        return new GetPublicSiteResponse(new PublicSite(
            $structure->code()->value(),
            $structure->name()->value(),
            $structure->country()?->value(),
            $language->value(),
            $structure->languages()->codes(),
            $this->views->many($this->publications->published($structure->id(), $language, $now, $filter, $page->size, $page->offset())),
            array_map(static fn (BlogCategory $category): BlogCategoryView => BlogCategoryView::of($category, $language), $this->categories->ofStructure($structure->id())),
            $type,
            $label,
            $query?->text(),
            $page->number,
            $page->count($total),
            $total,
        ));
    }

    /**
     * @return array{PublicationFilter, ?string, ?string}
     *
     * @throws BlogCategoryNotFoundException
     * @throws AccountNotFoundException
     */
    private function filter(Structure $structure, LanguageCode $language, GetPublicSiteRequest $request): array
    {
        try {
            if (null !== $request->category) {
                $category = $this->categories->getBySlug($structure->id(), new Slug($request->category));

                return [new PublicationFilter(categoryId: $category->id()), 'category', $category->nameIn($language)];
            }
            if (null !== $request->tag) {
                $tag = new Slug($request->tag);

                return [new PublicationFilter(tag: $tag), 'tag', $tag->value()];
            }
            if (null !== $request->author) {
                $author = $this->accounts->get(AccountId::make($request->author, $this->idValidator));

                return [new PublicationFilter(authorId: $author->id()), 'author', $author->displayName()->value()];
            }
        } catch (InvalidValueException) {
            throw match (true) {
                null !== $request->category => BlogCategoryNotFoundException::withSlug($request->category),
                null !== $request->tag => BlogCategoryNotFoundException::withTag($request->tag),
                default => AccountNotFoundException::withId((string) $request->author),
            };
        }

        return [PublicationFilter::none(), null, null];
    }
}
