<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\CreateDocument;

use App\Application\Service\Document\DocumentPresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Document;
use App\Domain\Entity\DocumentEvent;
use App\Domain\Entity\DocumentVersion;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Document\DocumentNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\DocumentRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Document\DocumentEventId;
use App\Domain\ValueObject\Document\DocumentId;
use App\Domain\ValueObject\Document\DocumentVersionId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A coordinator or an administrator of a structure registers a document with the text of its
 * first version, preparatory (LOT 01, step 6, DOC-01).
 *
 * @implements UseCaseInterface<CreateDocumentRequest, CreateDocumentResponse>
 */
final readonly class CreateDocumentUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private DocumentRepositoryInterface $documents,
        private DocumentPresenter $presenter,
        private TransactionInterface $transaction,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param CreateDocumentRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     * @throws DocumentNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): CreateDocumentResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Coordinator);
        $classification = null === $request->classification || '' === trim($request->classification) ? null : new Label($request->classification, 100);
        $now = $this->clock->now();

        $document = new Document(DocumentId::make($this->idGenerator->generate()), $structure->id(), new Label($request->reference, 50), new Label($request->title), $classification, $actor->id(), $now);
        $version = new DocumentVersion(DocumentVersionId::make($this->idGenerator->generate()), $document->id(), $document->takeNextVersionNumber(), new Text($request->content), $actor->id(), $now);
        $this->transaction->run(function () use ($document, $version, $actor, $now): void {
            $this->documents->save($document);
            $this->documents->saveVersion($version);
            $this->documents->addEvent(DocumentEvent::created(DocumentEventId::make($this->idGenerator->generate()), $document, $actor->id(), $now));
            $this->documents->addEvent(DocumentEvent::ofVersion(DocumentEventId::make($this->idGenerator->generate()), $version, $actor->id(), $now));
        });

        return new CreateDocumentResponse($this->presenter->present($actor, $document));
    }
}
