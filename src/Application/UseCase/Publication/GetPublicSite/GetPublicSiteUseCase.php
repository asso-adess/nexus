<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetPublicSite;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Publication\SiteNotFoundException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Publication\PublicationDetails;
use App\Domain\ReadModel\Publication\PublicSite;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Structure\StructureCode;

/**
 * The public site of a structure in one of its languages (anyone); 404 for another language.
 *
 * @implements UseCaseInterface<GetPublicSiteRequest, GetPublicSiteResponse>
 */
final readonly class GetPublicSiteUseCase implements UseCaseInterface
{
    public function __construct(
        private StructureRepositoryInterface $structures,
        private PublicationRepositoryInterface $publications,
    ) {}

    /**
     * @param GetPublicSiteRequest $request
     *
     * @throws SiteNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetPublicSiteResponse
    {
        try {
            $structure = $this->structures->getByCode(new StructureCode($request->structureCode));
            $language = new LanguageCode($request->language);
        } catch (InvalidValueException|StructureNotFoundException) {
            throw SiteNotFoundException::create($request->structureCode, $request->language);
        }
        if (!$structure->speaks($language)) {
            throw SiteNotFoundException::create($request->structureCode, $request->language);
        }

        return new GetPublicSiteResponse(new PublicSite(
            $structure->code()->value(),
            $structure->name()->value(),
            $structure->country()?->value(),
            $language->value(),
            $structure->languages()->codes(),
            array_map(PublicationDetails::of(...), $this->publications->published($structure->id(), $language)),
        ));
    }
}
