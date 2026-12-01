<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetSitemap;

use App\Application\Service\Publication\PublicSites;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Publication;
use App\Domain\Exception\Publication\SiteNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\ReadModel\Publication\Sitemap;
use App\Domain\ReadModel\Publication\SitemapEntry;

/**
 * Pages of a structure's public site for search engines (anyone).
 *
 * @implements UseCaseInterface<GetSitemapRequest, GetSitemapResponse>
 */
final readonly class GetSitemapUseCase implements UseCaseInterface
{
    public function __construct(
        private PublicSites $sites,
        private PublicationRepositoryInterface $publications,
        private ClockInterface $clock,
    ) {}

    /**
     * @param GetSitemapRequest $request
     *
     * @throws SiteNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetSitemapResponse
    {
        $structure = $this->sites->structure($request->structureCode);

        return new GetSitemapResponse(new Sitemap(
            $structure->code()->value(),
            $structure->languages()->codes(),
            array_map(
                static fn (Publication $publication): SitemapEntry => new SitemapEntry($publication->language()->value(), $publication->slug()->value(), $publication->publishedAt() ?? $publication->createdAt()),
                $this->publications->publishedOfStructure($structure->id(), $this->clock->now()),
            ),
        ));
    }
}
