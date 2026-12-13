<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\PrepareDocumentVersion;

use App\Application\Service\Document\DocumentPresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\DocumentEvent;
use App\Domain\Entity\DocumentVersion;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Document\DocumentNotFoundException;
use App\Domain\Exception\Document\InvalidDocumentChangeException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\DocumentRepositoryInterface;
use App\Domain\ValueObject\Document\DocumentEventId;
use App\Domain\ValueObject\Document\DocumentId;
use App\Domain\ValueObject\Document\DocumentVersionId;
use App\Domain\ValueObject\Document\DocumentVersionStatus;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\Text;

/**
 * A coordinator or an administrator of the structure prepares a new version of a document, with
 * the next number. One preparatory version at a time; the versions already approved stay as they
 * are.
 *
 * @implements UseCaseInterface<PrepareDocumentVersionRequest, PrepareDocumentVersionResponse>
 */
final readonly class PrepareDocumentVersionUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private DocumentRepositoryInterface $documents,
        private DocumentPresenter $presenter,
        private TransactionInterface $transaction,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param PrepareDocumentVersionRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws DocumentNotFoundException
     * @throws InvalidDocumentChangeException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): PrepareDocumentVersionResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $document = $this->documents->get(DocumentId::make($request->documentId, $this->idValidator));
        } catch (InvalidValueException) {
            throw DocumentNotFoundException::withId($request->documentId);
        }
        if (!$this->presenter->manages($actor, $document)) {
            $this->presenter->present($actor, $document);
            throw ActionNotAllowedException::missingRole(HabilitationRole::Coordinator->value);
        }
        if (null !== $this->documents->findVersion($document->id(), DocumentVersionStatus::Preparatory)) {
            throw InvalidDocumentChangeException::preparatoryVersionExists();
        }
        $content = new Text($request->content);
        $now = $this->clock->now();
        $version = new DocumentVersion(DocumentVersionId::make($this->idGenerator->generate()), $document->id(), $document->takeNextVersionNumber(), $content, $actor->id(), $now);
        $this->transaction->run(function () use ($document, $version, $actor, $now): void {
            $this->documents->save($document);
            $this->documents->saveVersion($version);
            $this->documents->addEvent(DocumentEvent::ofVersion(DocumentEventId::make($this->idGenerator->generate()), $version, $actor->id(), $now));
        });

        return new PrepareDocumentVersionResponse($this->presenter->present($actor, $document));
    }
}
