<?php

declare(strict_types=1);

namespace App\Application\Service\Publication;

use App\Domain\Entity\Structure;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Publication\SiteNotFoundException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Publication\SiteHeader;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Structure\StructureCode;

/**
 * The public sites of the structures (ADR 0012): one per structure and language it publishes in.
 */
final readonly class PublicSites
{
    public function __construct(
        private StructureRepositoryInterface $structures,
    ) {}

    /**
     * The structure of a site; 404 for an unknown structure or a language it does not publish in.
     *
     * @return array{Structure, LanguageCode}
     *
     * @throws SiteNotFoundException
     */
    public function find(string $structureCode, string $language): array
    {
        try {
            $structure = $this->structures->getByCode(new StructureCode($structureCode));
            $code = new LanguageCode($language);
        } catch (InvalidValueException|StructureNotFoundException) {
            throw SiteNotFoundException::create($structureCode, $language);
        }
        if (!$structure->speaks($code)) {
            throw SiteNotFoundException::create($structureCode, $language);
        }

        return [$structure, $code];
    }

    /**
     * @throws SiteNotFoundException
     */
    public function structure(string $structureCode): Structure
    {
        try {
            return $this->structures->getByCode(new StructureCode($structureCode));
        } catch (InvalidValueException|StructureNotFoundException) {
            throw SiteNotFoundException::create($structureCode, '*');
        }
    }

    public static function header(Structure $structure, LanguageCode $language): SiteHeader
    {
        return new SiteHeader($structure->code()->value(), $structure->name()->value(), $structure->country()?->value(), $language->value(), $structure->languages()->codes());
    }
}
