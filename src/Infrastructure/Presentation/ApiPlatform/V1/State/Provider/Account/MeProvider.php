<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Account;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Account\GetAccount\GetAccountRequest;
use App\Application\UseCase\Account\GetAccount\GetAccountUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account\AccountOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<AccountOutput>
 */
final readonly class MeProvider implements ProviderInterface
{
    public function __construct(
        private GetAccountUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): AccountOutput
    {
        return AccountOutput::fromReadModel($this->useCase->execute(new GetAccountRequest($this->currentUser->id()))->readModel);
    }
}
