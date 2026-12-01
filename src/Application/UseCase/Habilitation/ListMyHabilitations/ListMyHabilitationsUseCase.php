<?php

declare(strict_types=1);

namespace App\Application\UseCase\Habilitation\ListMyHabilitations;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Security\HabilitationPresenter;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Repository\HabilitationRepositoryInterface;

/**
 * The structures the actor belongs to, with their role.
 *
 * @implements UseCaseInterface<ListMyHabilitationsRequest, ListMyHabilitationsResponse>
 */
final readonly class ListMyHabilitationsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private HabilitationRepositoryInterface $habilitations,
        private HabilitationPresenter $presenter,
    ) {}

    /**
     * @param ListMyHabilitationsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws AccountNotFoundException
     * @throws StructureNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListMyHabilitationsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);

        return new ListMyHabilitationsResponse($this->presenter->presentAll($this->habilitations->ofAccount($actor->id())));
    }
}
