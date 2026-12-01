<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Publication;

use App\Application\UseCase\Publication\GetPublicSite\GetPublicSiteRequest;
use App\Application\UseCase\Publication\GetPublicSite\GetPublicSiteUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Public site of a structure, in one of its languages, possibly narrowed to a category, a tag or an
 * author (anyone).
 */
final class PublicSiteController extends AbstractController
{
    public function __construct(
        private readonly GetPublicSiteUseCase $useCase,
    ) {}

    #[Route('/site/{code}/{language}', name: 'public_site', requirements: ['language' => '[a-z]{2}'], methods: ['GET'])]
    #[Route('/site/{code}/{language}/categories/{category}', name: 'public_site_category', requirements: ['language' => '[a-z]{2}'], methods: ['GET'])]
    #[Route('/site/{code}/{language}/tags/{tag}', name: 'public_site_tag', requirements: ['language' => '[a-z]{2}'], methods: ['GET'])]
    #[Route('/site/{code}/{language}/auteurs/{author}', name: 'public_site_author', requirements: ['language' => '[a-z]{2}'], methods: ['GET'])]
    public function __invoke(string $code, string $language, ?string $category = null, ?string $tag = null, ?string $author = null): Response
    {
        return $this->render('publication/site.html.twig', ['site' => $this->useCase->execute(new GetPublicSiteRequest($code, $language, $category, $tag, $author))->readModel]);
    }
}
