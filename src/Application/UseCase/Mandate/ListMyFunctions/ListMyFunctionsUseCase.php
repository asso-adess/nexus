<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mandate\ListMyFunctions;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Security\CompetentAuthority;
use App\Application\Service\Security\MandatePresenter;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\MandateRepositoryInterface;
use App\Domain\ReadModel\Mandate\DelegationDetails;
use App\Domain\ReadModel\Mandate\MandateDetails;
use App\Domain\ReadModel\Mandate\MyFunctions;
use App\Domain\ValueObject\Mandate\Power;

/**
 * The functions the person holds and the delegations they received, in every structure, and
 * whether they have exceptional accesses to decide: shown in their space.
 *
 * @implements UseCaseInterface<ListMyFunctionsRequest, ListMyFunctionsResponse>
 */
final readonly class ListMyFunctionsUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private CompetentAuthority $authority,
        private MandateRepositoryInterface $mandates,
        private MandatePresenter $presenter,
        private ClockInterface $clock,
    ) {}

    /**
     * @param ListMyFunctionsRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws AccountNotFoundException
     * @throws StructureNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): ListMyFunctionsResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $now = $this->clock->now();
        $mandates = [];
        foreach ($this->mandates->ofAccount($actor->id()) as $mandate) {
            if (!\in_array($mandate->statusAt($now), ['ended', 'expired'], true)) {
                $mandates[] = $mandate;
            }
        }
        $delegations = [];
        foreach ($this->mandates->delegationsTo($actor->id()) as $delegation) {
            if (\in_array($delegation->statusAt($now), ['in_force', 'upcoming'], true)) {
                $delegations[] = $delegation;
            }
        }

        return new ListMyFunctionsResponse(new MyFunctions(
            array_map(fn ($mandate): MandateDetails => $this->presenter->mandate($mandate), $mandates),
            array_map(fn ($delegation): DelegationDetails => $this->presenter->delegation($delegation), $delegations),
            [] !== $this->authority->structuresOf($actor, Power::ApproveExceptionalAccess),
        ));
    }
}
