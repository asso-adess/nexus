<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetPublicArticle;

use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Publication\PublicSites;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\SiteNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\ReadModel\Publication\PublicArticle;
use App\Domain\ReadModel\Publication\TranslationView;
use App\Domain\ValueObject\Shared\Slug;

/**
 * A published article of a structure's site, found by its address (anyone).
 *
 * @implements UseCaseInterface<GetPublicArticleRequest, GetPublicArticleResponse>
 */
final readonly class GetPublicArticleUseCase implements UseCaseInterface
{
    public function __construct(
        private PublicSites $sites,
        private PublicationRepositoryInterface $publications,
        private PublicationViews $views,
        private ClockInterface $clock,
    ) {}

    /**
     * @param GetPublicArticleRequest $request
     *
     * @throws SiteNotFoundException
     * @throws PublicationNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetPublicArticleResponse
    {
        [$structure, $language] = $this->sites->find($request->structureCode, $request->language);
        try {
            $slug = new Slug($request->slug);
        } catch (InvalidValueException) {
            throw PublicationNotFoundException::withSlug($request->slug);
        }
        $now = $this->clock->now();
        $publication = $this->publications->getPublishedBySlug($structure->id(), $language, $slug, $now);

        return new GetPublicArticleResponse(new PublicArticle(
            PublicSites::header($structure, $language),
            $this->views->one($publication),
            $this->views->many($this->publications->related($publication, $now)),
            array_map(TranslationView::of(...), $this->publications->translations($publication, $now)),
        ));
    }
}
