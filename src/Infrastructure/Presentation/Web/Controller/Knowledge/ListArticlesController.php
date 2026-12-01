<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Knowledge;

use App\Application\UseCase\Knowledge\SearchArticles\SearchArticlesRequest;
use App\Application\UseCase\Knowledge\SearchArticles\SearchArticlesUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Knowledge base: the articles the visitor may read (public ones for anonymous visitors).
 */
final class ListArticlesController extends AbstractController
{
    public function __construct(
        private readonly SearchArticlesUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/connaissances', name: 'knowledge_list', methods: ['GET'])]
    public function __invoke(): Response
    {
        return $this->render('knowledge/list.html.twig', ['articles' => $this->useCase->execute(new SearchArticlesRequest($this->currentUser->idOrNull()))->readModel]);
    }
}
