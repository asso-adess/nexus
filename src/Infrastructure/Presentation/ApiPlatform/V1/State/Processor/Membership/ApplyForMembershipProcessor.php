<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Membership;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Membership\ApplyForMembership\ApplyForMembershipRequest;
use App\Application\UseCase\Membership\ApplyForMembership\ApplyForMembershipUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Membership\ApplyForMembershipInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Membership\MembershipApplicationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<ApplyForMembershipInput, MembershipApplicationOutput>
 */
final readonly class ApplyForMembershipProcessor implements ProcessorInterface
{
    public function __construct(
        private ApplyForMembershipUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): MembershipApplicationOutput
    {
        return MembershipApplicationOutput::fromReadModel($this->useCase->execute(new ApplyForMembershipRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->motivation))->readModel);
    }
}
