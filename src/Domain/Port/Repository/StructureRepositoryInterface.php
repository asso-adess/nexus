<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Structure;
use App\Domain\Exception\Structure\StructureAlreadyExistsException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\ValueObject\Structure\StructureCode;
use App\Domain\ValueObject\Structure\StructureId;

interface StructureRepositoryInterface
{
    /**
     * @throws StructureAlreadyExistsException when the code is already used
     */
    public function save(Structure $structure): void;

    /**
     * @throws StructureNotFoundException
     */
    public function get(StructureId $id): Structure;

    /**
     * @throws StructureNotFoundException
     */
    public function getByCode(StructureCode $code): Structure;

    public function findInternational(): ?Structure;

    /**
     * International first, then national associations by code.
     *
     * @return list<Structure>
     */
    public function all(): array;
}
