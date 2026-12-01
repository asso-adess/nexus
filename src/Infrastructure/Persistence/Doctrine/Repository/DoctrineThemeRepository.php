<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Theme;
use App\Domain\Exception\Theme\ThemeAlreadyExistsException;
use App\Domain\Exception\Theme\ThemeNotFoundException;
use App\Domain\Port\Repository\ThemeRepositoryInterface;
use App\Domain\ValueObject\Shared\Slug;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineThemeRepository implements ThemeRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Theme $theme): void
    {
        try {
            $this->entityManager->persist($theme);
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            throw ThemeAlreadyExistsException::create();
        }
    }

    public function getByCode(Slug $code): Theme
    {
        return $this->entityManager->getRepository(Theme::class)->findOneBy(['code' => $code]) ?? throw ThemeNotFoundException::withCode($code->value());
    }

    public function all(): array
    {
        return $this->entityManager->getRepository(Theme::class)->findBy([], ['code' => 'ASC']);
    }
}
