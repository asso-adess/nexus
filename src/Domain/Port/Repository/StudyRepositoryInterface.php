<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Study;
use App\Domain\Entity\StudyContributor;
use App\Domain\Exception\Study\AlreadyContributorException;
use App\Domain\Exception\Study\StudyNotFoundException;
use App\Domain\ValueObject\Structure\StructureId;
use App\Domain\ValueObject\Study\StudyId;

interface StudyRepositoryInterface
{
    public function save(Study $study): void;

    /**
     * @throws StudyNotFoundException
     */
    public function get(StudyId $id): Study;

    /**
     * @return list<Study> the most recently updated first
     */
    public function ofStructure(StructureId $structureId): array;

    /**
     * @throws AlreadyContributorException
     */
    public function saveContributor(StudyContributor $contributor): void;

    /**
     * @return list<StudyContributor>
     */
    public function contributorsOf(StudyId $studyId): array;
}
