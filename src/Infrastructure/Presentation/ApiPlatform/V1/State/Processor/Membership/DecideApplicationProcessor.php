<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Membership;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Membership\DecideApplication\DecideApplicationRequest;
use App\Application\UseCase\Membership\DecideApplication\DecideApplicationUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Membership\DecideApplicationInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Membership\MembershipApplicationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<DecideApplicationInput, MembershipApplicationOutput>
 */
final readonly class DecideApplicationProcessor implements ProcessorInterface
{
    public function __construct(
        private DecideApplicationUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): MembershipApplicationOutput
    {
        return MembershipApplicationOutput::fromReadModel($this->useCase->execute(new DecideApplicationRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->decision))->readModel);
    }
}
