<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetNetworkBlog;

use App\Application\Service\Publication\PublicationViews;
use App\Application\Service\Publication\PublicSites;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Publication;
use App\Domain\Entity\Structure;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Publication\NetworkArticle;
use App\Domain\ReadModel\Publication\NetworkBlog;
use App\Domain\ValueObject\Shared\CountryCode;
use App\Domain\ValueObject\Shared\LanguageCode;

/**
 * The blog of the whole network: the articles of every structure's site, optionally of one
 * country and one language (anyone).
 *
 * @implements UseCaseInterface<GetNetworkBlogRequest, GetNetworkBlogResponse>
 */
final readonly class GetNetworkBlogUseCase implements UseCaseInterface
{
    public function __construct(
        private StructureRepositoryInterface $structures,
        private PublicationRepositoryInterface $publications,
        private PublicationViews $views,
        private ClockInterface $clock,
    ) {}

    /**
     * @param GetNetworkBlogRequest $request
     *
     * @throws InvalidValueException when the country or the language is not a valid code
     */
    public function execute(UseCaseRequestInterface $request): GetNetworkBlogResponse
    {
        $country = null === $request->country || '' === $request->country ? null : new CountryCode($request->country);
        $language = null === $request->language || '' === $request->language ? null : new LanguageCode($request->language);
        $structures = [];
        $countries = [];
        $languages = [];
        foreach ($this->structures->all() as $structure) {
            $structures[$structure->id()->value()] = $structure;
            if (null !== $structure->country()) {
                $countries[] = $structure->country()->value();
            }
            array_push($languages, ...$structure->languages()->codes());
        }
        $countries = array_values(array_unique($countries));
        $languages = array_values(array_unique($languages));
        sort($countries);
        sort($languages);

        $articles = [];
        foreach ($this->publications->network($this->clock->now(), $country, $language) as $publication) {
            $structure = $structures[$publication->structureId()->value()] ?? null;
            if ($structure instanceof Structure) {
                $articles[] = $this->article($structure, $publication);
            }
        }

        return new GetNetworkBlogResponse(new NetworkBlog($country?->value(), $language?->value(), $countries, $languages, $articles));
    }

    private function article(Structure $structure, Publication $publication): NetworkArticle
    {
        return new NetworkArticle(PublicSites::header($structure, $publication->language()), $this->views->one($publication));
    }
}
