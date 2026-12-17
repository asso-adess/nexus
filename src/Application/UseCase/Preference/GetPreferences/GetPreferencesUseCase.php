<?php

declare(strict_types=1);

namespace App\Application\UseCase\Preference\GetPreferences;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\PreferencesRepositoryInterface;
use App\Domain\ReadModel\Preference\PreferencesDetails;

/**
 * @implements UseCaseInterface<GetPreferencesRequest, GetPreferencesResponse>
 */
final readonly class GetPreferencesUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private PreferencesRepositoryInterface $preferences,
    ) {}

    /**
     * @param GetPreferencesRequest $request
     *
     * @throws ActionNotAllowedException
     */
    public function execute(UseCaseRequestInterface $request): GetPreferencesResponse
    {
        return new GetPreferencesResponse(PreferencesDetails::of($this->preferences->of($this->accessControl->actor($request->actorId)->id())));
    }
}
