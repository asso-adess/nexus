<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Account;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Account\RegisterAccount\RegisterAccountRequest;
use App\Application\UseCase\Account\RegisterAccount\RegisterAccountUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account\AccountOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account\RegisterAccountInput;

/**
 * @implements ProcessorInterface<RegisterAccountInput, AccountOutput>
 */
final readonly class RegisterAccountProcessor implements ProcessorInterface
{
    public function __construct(
        private RegisterAccountUseCase $useCase,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AccountOutput
    {
        return AccountOutput::fromReadModel($this->useCase->execute(new RegisterAccountRequest($data->email, $data->displayName, $data->password, $data->preferredLanguage))->readModel);
    }
}
