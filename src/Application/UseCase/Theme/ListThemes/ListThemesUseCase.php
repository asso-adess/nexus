<?php

declare(strict_types=1);

namespace App\Application\UseCase\Theme\ListThemes;

use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Port\Repository\ThemeRepositoryInterface;
use App\Domain\ReadModel\Theme\ThemeDetails;

/**
 * The master referential of themes (public).
 *
 * @implements UseCaseInterface<ListThemesRequest, ListThemesResponse>
 */
final readonly class ListThemesUseCase implements UseCaseInterface
{
    public function __construct(
        private ThemeRepositoryInterface $themes,
    ) {}

    /**
     * @param ListThemesRequest $request
     */
    public function execute(UseCaseRequestInterface $request): ListThemesResponse
    {
        return new ListThemesResponse(array_map(ThemeDetails::of(...), $this->themes->all()));
    }
}
