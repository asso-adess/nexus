<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\AiSuggestion;
use App\Domain\Exception\Ai\AiSuggestionNotFoundException;
use App\Domain\Port\Repository\AiSuggestionRepositoryInterface;
use App\Domain\ValueObject\Ai\AiSuggestionId;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineAiSuggestionRepository implements AiSuggestionRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(AiSuggestion $suggestion): void
    {
        $this->entityManager->persist($suggestion);
        $this->entityManager->flush();
    }

    public function get(AiSuggestionId $id): AiSuggestion
    {
        return $this->entityManager->find(AiSuggestion::class, $id->value()) ?? throw AiSuggestionNotFoundException::withId($id->value());
    }

    public function ofArticle(KnowledgeArticleId $articleId): array
    {
        return $this->entityManager->getRepository(AiSuggestion::class)->findBy(['articleId' => $articleId], ['createdAt' => 'DESC']);
    }
}
