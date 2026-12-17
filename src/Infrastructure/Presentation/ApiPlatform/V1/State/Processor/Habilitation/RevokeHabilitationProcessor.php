<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Habilitation;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Habilitation\RevokeHabilitation\RevokeHabilitationRequest;
use App\Application\UseCase\Habilitation\RevokeHabilitation\RevokeHabilitationUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<mixed, null>
 */
final readonly class RevokeHabilitationProcessor implements ProcessorInterface
{
    public function __construct(
        private RevokeHabilitationUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): null
    {
        $this->useCase->execute(new RevokeHabilitationRequest($this->currentUser->id(), $uriVariables['id'] ?? ''));

        return null;
    }
}
