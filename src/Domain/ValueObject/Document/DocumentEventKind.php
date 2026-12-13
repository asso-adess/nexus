<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Document;

/**
 * What happened to a document, kept in its history (added to, never changed).
 */
enum DocumentEventKind: string
{
    case Created = 'created';
    case Renamed = 'renamed';
    case VersionPrepared = 'version_prepared';
    case VersionApproved = 'version_approved';
    case VersionInForce = 'version_in_force';
    case VersionReplaced = 'version_replaced';
    case VersionArchived = 'version_archived';

    public static function of(DocumentVersionStatus $status): self
    {
        return match ($status) {
            DocumentVersionStatus::Preparatory => self::VersionPrepared,
            DocumentVersionStatus::Approved => self::VersionApproved,
            DocumentVersionStatus::InForce => self::VersionInForce,
            DocumentVersionStatus::Replaced => self::VersionReplaced,
            DocumentVersionStatus::Archived => self::VersionArchived,
        };
    }
}
