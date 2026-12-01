<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Knowledge;

use App\Application\UseCase\Ai\ListArticleSuggestions\ListArticleSuggestionsRequest;
use App\Application\UseCase\Ai\ListArticleSuggestions\ListArticleSuggestionsUseCase;
use App\Application\UseCase\Knowledge\GetArticle\GetArticleRequest;
use App\Application\UseCase\Knowledge\GetArticle\GetArticleUseCase;
use App\Application\UseCase\Theme\ListThemes\ListThemesRequest;
use App\Application\UseCase\Theme\ListThemes\ListThemesUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ShowArticleController extends AbstractController
{
    public function __construct(
        private readonly GetArticleUseCase $useCase,
        private readonly ListThemesUseCase $themes,
        private readonly ListArticleSuggestionsUseCase $suggestions,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/connaissances/{id}', name: 'knowledge_show', requirements: ['id' => '[0-9a-f-]{36}'], methods: ['GET'])]
    public function __invoke(string $id): Response
    {
        $article = $this->useCase->execute(new GetArticleRequest($this->currentUser->idOrNull(), $id))->readModel;

        return $this->render('knowledge/show.html.twig', [
            'article' => $article,
            'themes' => $this->themes->execute(new ListThemesRequest())->readModel,
            'suggestions' => $article->canEdit ? $this->suggestions->execute(new ListArticleSuggestionsRequest($this->currentUser->id(), $id))->readModel : [],
        ]);
    }
}
