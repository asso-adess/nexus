<?php

declare(strict_types=1);

namespace App\Application\UseCase\Theme\CreateTheme;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Theme;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Theme\ThemeAlreadyExistsException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Repository\ThemeRepositoryInterface;
use App\Domain\ReadModel\Theme\ThemeDetails;
use App\Domain\ValueObject\Shared\KeywordList;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Theme\ThemeId;

/**
 * A platform administrator adds a theme to the master referential.
 *
 * @implements UseCaseInterface<CreateThemeRequest, CreateThemeResponse>
 */
final readonly class CreateThemeUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private ThemeRepositoryInterface $themes,
        private IdGeneratorInterface $idGenerator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param CreateThemeRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws InvalidValueException
     * @throws ThemeAlreadyExistsException
     */
    public function execute(UseCaseRequestInterface $request): CreateThemeResponse
    {
        $this->accessControl->platformAdmin($request->actorId);
        $theme = new Theme(
            ThemeId::make($this->idGenerator->generate()),
            new Slug($request->code),
            new Label($request->labelFr, 120),
            new Label($request->labelEn, 120),
            KeywordList::fromString($request->keywords),
            $this->clock->now(),
        );
        $this->themes->save($theme);

        return new CreateThemeResponse(ThemeDetails::of($theme));
    }
}
