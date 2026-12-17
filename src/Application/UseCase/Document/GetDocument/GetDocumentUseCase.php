<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\GetDocument;

use App\Application\Service\Document\DocumentPresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Document\DocumentNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\DocumentRepositoryInterface;
use App\Domain\ValueObject\Document\DocumentId;

/**
 * A document: its version in force for the members of its structure; every version and the
 * history for its coordinators and administrators. For anyone else it does not exist (404).
 *
 * @implements UseCaseInterface<GetDocumentRequest, GetDocumentResponse>
 */
final readonly class GetDocumentUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private DocumentRepositoryInterface $documents,
        private DocumentPresenter $presenter,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param GetDocumentRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws DocumentNotFoundException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): GetDocumentResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $document = $this->documents->get(DocumentId::make($request->documentId, $this->idValidator));
        } catch (InvalidValueException) {
            throw DocumentNotFoundException::withId($request->documentId);
        }

        return new GetDocumentResponse($this->presenter->present($actor, $document));
    }
}
