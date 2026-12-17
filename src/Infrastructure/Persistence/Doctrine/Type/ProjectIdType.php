<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Project\ProjectId;

/**
 * @extends AbstractIdentifierType<ProjectId>
 */
final class ProjectIdType extends AbstractIdentifierType
{
    protected function create(string $value): ProjectId
    {
        return ProjectId::make($value);
    }
}
