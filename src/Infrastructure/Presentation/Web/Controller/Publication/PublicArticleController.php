<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Publication;

use App\Application\UseCase\Publication\GetPublicArticle\GetPublicArticleRequest;
use App\Application\UseCase\Publication\GetPublicArticle\GetPublicArticleUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * A published article of a structure's public site (anyone).
 */
final class PublicArticleController extends AbstractController
{
    public function __construct(
        private readonly GetPublicArticleUseCase $useCase,
    ) {}

    #[Route('/site/{code}/{language}/articles/{slug}', name: 'public_article', requirements: ['language' => '[a-z]{2}'], methods: ['GET'])]
    public function __invoke(string $code, string $language, string $slug): Response
    {
        return $this->render('publication/article.html.twig', ['page' => $this->useCase->execute(new GetPublicArticleRequest($code, $language, $slug))->readModel]);
    }
}
