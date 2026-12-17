<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Account;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Account\ReviewAccount\ReviewAccountRequest;
use App\Application\UseCase\Account\ReviewAccount\ReviewAccountUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account\AccountOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account\ReviewAccountInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<ReviewAccountInput, AccountOutput>
 */
final readonly class ReviewAccountProcessor implements ProcessorInterface
{
    public function __construct(
        private ReviewAccountUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AccountOutput
    {
        return AccountOutput::fromReadModel($this->useCase->execute(new ReviewAccountRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->transition))->readModel);
    }
}
