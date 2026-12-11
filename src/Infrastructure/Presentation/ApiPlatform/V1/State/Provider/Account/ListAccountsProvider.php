<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Account;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Account\ListAccounts\ListAccountsRequest;
use App\Application\UseCase\Account\ListAccounts\ListAccountsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account\AccountOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\QueryParameters;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<AccountOutput>
 */
final readonly class ListAccountsProvider implements ProviderInterface
{
    public function __construct(
        private ListAccountsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @return list<AccountOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        $query = QueryParameters::fromContext($context);

        return array_map(AccountOutput::fromReadModel(...), $this->useCase->execute(new ListAccountsRequest(
            $this->currentUser->id(),
            $query->string('status'),
            $query->string('search'),
        ))->readModel);
    }
}
