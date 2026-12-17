<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Theme;
use App\Domain\Exception\Theme\ThemeAlreadyExistsException;
use App\Domain\Exception\Theme\ThemeNotFoundException;
use App\Domain\ValueObject\Shared\Slug;

interface ThemeRepositoryInterface
{
    /**
     * @throws ThemeAlreadyExistsException
     */
    public function save(Theme $theme): void;

    /**
     * @throws ThemeNotFoundException
     */
    public function getByCode(Slug $code): Theme;

    /**
     * All themes, by code.
     *
     * @return list<Theme>
     */
    public function all(): array;
}
