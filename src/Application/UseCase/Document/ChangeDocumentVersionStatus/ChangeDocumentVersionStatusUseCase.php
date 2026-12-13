<?php

declare(strict_types=1);

namespace App\Application\UseCase\Document\ChangeDocumentVersionStatus;

use App\Application\Service\Document\DocumentPresenter;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\DocumentEvent;
use App\Domain\Entity\DocumentVersion;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Document\DocumentNotFoundException;
use App\Domain\Exception\Document\DocumentVersionNotFoundException;
use App\Domain\Exception\Document\InvalidDocumentChangeException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Persistence\TransactionInterface;
use App\Domain\Port\Repository\DocumentRepositoryInterface;
use App\Domain\ValueObject\Document\DocumentEventId;
use App\Domain\ValueObject\Document\DocumentVersionId;
use App\Domain\ValueObject\Document\DocumentVersionStatus;
use App\Domain\ValueObject\Habilitation\HabilitationRole;

/**
 * An administrator of the structure approves a version (never one they wrote or rewrote: another
 * administrator must), brings an approved version into force (the version in force until then is
 * replaced, and the date of effect is recorded) or archives a version. Each step is kept in the
 * document's history. Bringing a new version into force does not withdraw any acceptance nor any
 * right: requiring the new version will be a separate human decision.
 *
 * @implements UseCaseInterface<ChangeDocumentVersionStatusRequest, ChangeDocumentVersionStatusResponse>
 */
final readonly class ChangeDocumentVersionStatusUseCase implements UseCaseInterface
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
     * @param ChangeDocumentVersionStatusRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws DocumentVersionNotFoundException
     * @throws DocumentNotFoundException
     * @throws InvalidDocumentChangeException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ChangeDocumentVersionStatusResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $version = $this->documents->getVersion(DocumentVersionId::make($request->versionId, $this->idValidator));
        } catch (InvalidValueException) {
            throw DocumentVersionNotFoundException::withId($request->versionId);
        }
        $document = $this->documents->get($version->documentId());
        if (!$this->accessControl->has($actor, $document->structureId(), HabilitationRole::Admin)) {
            $this->presenter->present($actor, $document);
            throw ActionNotAllowedException::missingRole(HabilitationRole::Admin->value);
        }
        $now = $this->clock->now();
        /** @var list<DocumentVersion> $changed */
        $changed = [$version];
        switch ($request->transition) {
            case 'approve':
                if ($version->wasWrittenBy($actor->id())) {
                    throw ActionNotAllowedException::ownDocumentVersion();
                }
                $version->approve($actor->id());
                break;
            case 'bring_into_force':
                $current = $this->documents->findVersion($document->id(), DocumentVersionStatus::InForce);
                $version->bringIntoForce($now);
                if (null !== $current) {
                    $current->replace();
                    array_unshift($changed, $current);
                }
                $document->versionBroughtIntoForce($version->number());
                break;
            case 'archive':
                $version->archive();
                $document->versionLeftForce($version->number());
                break;
            default:
                throw new InvalidValueException('The transition must be approve, bring_into_force or archive.');
        }

        $this->transaction->run(function () use ($document, $changed, $actor, $now): void {
            $this->documents->save($document);
            foreach ($changed as $each) {
                $this->documents->saveVersion($each);
                $this->documents->addEvent(DocumentEvent::ofVersion(DocumentEventId::make($this->idGenerator->generate()), $each, $actor->id(), $now));
            }
        });

        return new ChangeDocumentVersionStatusResponse($this->presenter->present($actor, $document));
    }
}
