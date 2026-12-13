<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\ReviseDocumentVersion;

use App\Application\Service\Document\DocumentPresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Document\DocumentNotFoundException;
use App\Domain\Exception\Document\DocumentVersionNotFoundException;
use App\Domain\Exception\Document\InvalidDocumentChangeException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\DocumentRepositoryInterface;
use App\Domain\ValueObject\Document\DocumentVersionId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\Text;

/**
 * A coordinator or an administrator of the structure rewrites the text of a preparatory version.
 * An approved version is frozen: a change takes a new version. Whoever rewrites it may no longer
 * approve it.
 *
 * @implements UseCaseInterface<ReviseDocumentVersionRequest, ReviseDocumentVersionResponse>
 */
final readonly class ReviseDocumentVersionUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private DocumentRepositoryInterface $documents,
        private DocumentPresenter $presenter,
        private IdValidatorInterface $idValidator,
    ) {}

    /**
     * @param ReviseDocumentVersionRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws DocumentVersionNotFoundException
     * @throws DocumentNotFoundException
     * @throws InvalidDocumentChangeException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ReviseDocumentVersionResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $version = $this->documents->getVersion(DocumentVersionId::make($request->versionId, $this->idValidator));
        } catch (InvalidValueException) {
            throw DocumentVersionNotFoundException::withId($request->versionId);
        }
        $document = $this->documents->get($version->documentId());
        if (!$this->presenter->manages($actor, $document)) {
            $this->presenter->present($actor, $document);
            throw ActionNotAllowedException::missingRole(HabilitationRole::Coordinator->value);
        }
        $version->revise(new Text($request->content), $actor->id());
        $this->documents->saveVersion($version);

        return new ReviseDocumentVersionResponse($this->presenter->present($actor, $document));
    }
}
