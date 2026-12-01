<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Publication;

use App\Application\UseCase\Publication\GetPublicSite\GetPublicSiteRequest;
use App\Application\UseCase\Publication\GetPublicSite\GetPublicSiteUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Public site of a structure, in one of its languages (anyone).
 */
final class PublicSiteController extends AbstractController
{
    public function __construct(
        private readonly GetPublicSiteUseCase $useCase,
    ) {}

    #[Route('/site/{code}/{language}', name: 'public_site', requirements: ['language' => '[a-z]{2}'], methods: ['GET'])]
    public function __invoke(string $code, string $language): Response
    {
        return $this->render('publication/site.html.twig', ['site' => $this->useCase->execute(new GetPublicSiteRequest($code, $language))->readModel]);
    }
}
