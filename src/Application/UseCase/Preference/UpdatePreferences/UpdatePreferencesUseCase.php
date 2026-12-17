<?php

declare(strict_types=1);

namespace App\Application\UseCase\Preference\UpdatePreferences;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\PreferencesRepositoryInterface;
use App\Domain\ReadModel\Preference\PreferencesDetails;
use App\Domain\ValueObject\Preference\Availability;
use App\Domain\ValueObject\Preference\DigestFrequency;
use App\Domain\ValueObject\Preference\QuietHours;

/**
 * A member sets their digest frequency, quiet hours (both or none) and availability.
 *
 * @implements UseCaseInterface<UpdatePreferencesRequest, UpdatePreferencesResponse>
 */
final readonly class UpdatePreferencesUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private PreferencesRepositoryInterface $preferences,
    ) {}

    /**
     * @param UpdatePreferencesRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): UpdatePreferencesResponse
    {
        $preferences = $this->preferences->of($this->accessControl->actor($request->actorId)->id());
        if ((null === $request->quietFrom) !== (null === $request->quietUntil)) {
            throw new InvalidValueException('Give both the start and the end of the quiet hours, or neither.');
        }
        $preferences->update(
            DigestFrequency::tryFrom($request->digestFrequency) ?? throw new InvalidValueException('Unknown digest frequency.'),
            null === $request->quietFrom || null === $request->quietUntil ? null : new QuietHours($request->quietFrom, $request->quietUntil),
            Availability::tryFrom($request->availability) ?? throw new InvalidValueException('Unknown availability.'),
        );
        $this->preferences->save($preferences);

        return new UpdatePreferencesResponse(PreferencesDetails::of($preferences));
    }
}
