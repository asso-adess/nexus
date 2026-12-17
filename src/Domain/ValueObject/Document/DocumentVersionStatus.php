<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Document;

/**
 * The life of a document version (LOT 01, step 6): preparatory → approved → in force → replaced,
 * and archived from any status but replaced. Only a preparatory version can still be written; an
 * approved one is frozen, a change takes a new version.
 */
enum DocumentVersionStatus: string
{
    case Preparatory = 'preparatory';
    case Approved = 'approved';
    case InForce = 'in_force';
    case Replaced = 'replaced';
    case Archived = 'archived';
}
