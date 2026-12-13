<?php

declare(strict_types=1);

namespace App\Application\Service\Document;

use App\Application\Service\Security\AccessControl;
use App\Domain\Entity\Account;
use App\Domain\Entity\Document;
use App\Domain\Entity\DocumentEvent;
use App\Domain\Entity\DocumentVersion;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Document\DocumentNotFoundException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\DocumentRepositoryInterface;
use App\Domain\ReadModel\Document\DocumentDetails;
use App\Domain\ReadModel\Document\DocumentEventDetails;
use App\Domain\ReadModel\Document\DocumentVersionDetails;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Document\DocumentVersionStatus;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * Who sees what of a document (LOT 01, step 6). Its coordinators and administrators manage the
 * documents of their structure and see every version and the history; a member sees the version
 * in force only, and a document without one does not exist for them (404). Administering the
 * platform opens nothing (ADR 0023).
 */
final readonly class DocumentPresenter
{
    public function __construct(
        private AccessControl $accessControl,
        private DocumentRepositoryInterface $documents,
        private AccountRepositoryInterface $accounts,
    ) {}

    public function manages(Account $actor, Document $document): bool
    {
        return $this->accessControl->has($actor, $document->structureId(), HabilitationRole::Coordinator);
    }

    /**
     * @throws DocumentNotFoundException when the actor may not read the document
     * @throws AccountNotFoundException
     */
    public function present(Account $actor, Document $document): DocumentDetails
    {
        $details = $this->presentOrNull($actor, $document);
        if (null === $details) {
            throw DocumentNotFoundException::withId($document->id()->value());
        }

        return $details;
    }

    /**
     * Null when the actor may not read the document.
     *
     * @throws AccountNotFoundException
     */
    public function presentOrNull(Account $actor, Document $document): ?DocumentDetails
    {
        $managed = $this->manages($actor, $document);
        if (!$managed && (null === $document->inForceVersionNumber() || !$this->accessControl->has($actor, $document->structureId(), HabilitationRole::Member))) {
            return null;
        }
        $versions = $this->documents->versionsOf($document->id());
        $inForce = null;
        foreach ($versions as $version) {
            if (DocumentVersionStatus::InForce === $version->status()) {
                $inForce = $this->version($version, $actor);
            }
        }
        if (!$managed) {
            return DocumentDetails::of($document, $inForce, null === $inForce ? [] : [$inForce], [], false, false);
        }

        return DocumentDetails::of(
            $document,
            $inForce,
            array_map(fn (DocumentVersion $version): DocumentVersionDetails => $this->version($version, $actor), $versions),
            array_map(fn (DocumentEvent $event): DocumentEventDetails => DocumentEventDetails::of($event, $this->name($event->actorId())), $this->documents->eventsOf($document->id())),
            true,
            $this->accessControl->has($actor, $document->structureId(), HabilitationRole::Admin),
        );
    }

    /**
     * @throws AccountNotFoundException
     */
    private function version(DocumentVersion $version, Account $reader): DocumentVersionDetails
    {
        return DocumentVersionDetails::of($version, $this->name($version->authorId()), $version->wasWrittenBy($reader->id()));
    }

    /**
     * @throws AccountNotFoundException
     */
    private function name(AccountId $id): string
    {
        return $this->accounts->get($id)->displayName()->value();
    }
}
