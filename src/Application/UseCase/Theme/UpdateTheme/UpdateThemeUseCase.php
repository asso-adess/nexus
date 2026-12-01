<?php

declare(strict_types=1);

namespace App\Application\UseCase\Theme\UpdateTheme;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Theme\ThemeAlreadyExistsException;
use App\Domain\Exception\Theme\ThemeNotFoundException;
use App\Domain\Port\Repository\ThemeRepositoryInterface;
use App\Domain\ReadModel\Theme\ThemeDetails;
use App\Domain\ValueObject\Shared\KeywordList;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;

/**
 * A platform administrator renames a theme or changes its keywords (its code never changes).
 *
 * @implements UseCaseInterface<UpdateThemeRequest, UpdateThemeResponse>
 */
final readonly class UpdateThemeUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ThemeRepositoryInterface $themes,
    ) {}

    /**
     * @param UpdateThemeRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws ThemeNotFoundException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): UpdateThemeResponse
    {
        $this->accessControl->platformAdmin($request->actorId);
        try {
            $theme = $this->themes->getByCode(new Slug($request->code));
        } catch (InvalidValueException) {
            throw ThemeNotFoundException::withCode($request->code);
        }
        $theme->update(new Label($request->labelFr, 120), new Label($request->labelEn, 120), KeywordList::fromString($request->keywords));
        try {
            $this->themes->save($theme);
        } catch (ThemeAlreadyExistsException $exception) {
            throw new \LogicException('An existing theme keeps its code.', 0, $exception);
        }

        return new UpdateThemeResponse(ThemeDetails::of($theme));
    }
}
