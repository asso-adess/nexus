<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Root;

use App\Application\UseCase\Publication\GetSitemap\GetSitemapRequest;
use App\Application\UseCase\Publication\GetSitemap\GetSitemapUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * sitemap.xml of a structure's public site, every language included (anyone).
 */
final class SitemapController extends AbstractController
{
    public function __construct(
        private readonly GetSitemapUseCase $useCase,
    ) {}

    #[Route('/site/{code}/sitemap.xml', name: 'public_sitemap', methods: ['GET'], format: 'xml')]
    public function __invoke(string $code): Response
    {
        $response = $this->render('publication/sitemap.xml.twig', ['sitemap' => $this->useCase->execute(new GetSitemapRequest($code))->readModel]);
        $response->headers->set('Content-Type', 'application/xml; charset=UTF-8');

        return $response;
    }
}
