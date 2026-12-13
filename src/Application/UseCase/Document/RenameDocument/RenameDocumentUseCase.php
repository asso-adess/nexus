<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\RenameDocument;

use App\Application\Service\Document\DocumentPresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\DocumentEvent;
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
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\Label;

/**
 * A coordinator or an administrator of the structure changes the reference, the title or the
 * classification of a document. Its identifier, its versions and every acceptance stay as they
 * are: nothing relies on these fields. The previous reference and title are kept in the history.
 *
 * @implements UseCaseInterface<RenameDocumentRequest, RenameDocumentResponse>
 */
final readonly class RenameDocumentUseCase implements UseCaseInterface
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
     * @param RenameDocumentRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws DocumentNotFoundException
     * @throws InvalidDocumentChangeException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): RenameDocumentResponse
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
        $reference = new Label($request->reference, 50);
        $title = new Label($request->title);
        $classification = null === $request->classification || '' === trim($request->classification) ? null : new Label($request->classification, 100);
        $previous = $document->reference()->value().' · '.$document->title()->value();
        if ($previous === $reference->value().' · '.$title->value() && $document->classification()?->value() === $classification?->value()) {
            throw InvalidDocumentChangeException::nothingToChange();
        }
        $document->rename($reference, $title, $classification);
        $now = $this->clock->now();
        $this->transaction->run(function () use ($document, $previous, $actor, $now): void {
            $this->documents->save($document);
            $this->documents->addEvent(DocumentEvent::renamed(DocumentEventId::make($this->idGenerator->generate()), $document, $previous, $actor->id(), $now));
        });

        return new RenameDocumentResponse($this->presenter->present($actor, $document));
    }
}
