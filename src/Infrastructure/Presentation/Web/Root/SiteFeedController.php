<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Root;

use App\Application\UseCase\Publication\GetPublicSite\GetPublicSiteRequest;
use App\Application\UseCase\Publication\GetPublicSite\GetPublicSiteUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * RSS 2.0 feed of a structure's site in one of its languages: its 20 latest articles (public).
 */
final class SiteFeedController extends AbstractController
{
    public const int ITEMS = 20;

    public function __construct(
        private readonly GetPublicSiteUseCase $useCase,
    ) {}

    #[Route('/site/{code}/{language}/rss.xml', name: 'public_feed', requirements: ['language' => '[a-z]{2}'], methods: ['GET'], format: 'xml')]
    public function __invoke(string $code, string $language): Response
    {
        $response = $this->render('publication/rss.xml.twig', ['site' => $this->useCase->execute(new GetPublicSiteRequest($code, $language, perPage: self::ITEMS))->readModel]);
        $response->headers->set('Content-Type', 'application/rss+xml; charset=UTF-8');
        $response->setPublic();
        $response->setMaxAge(900);

        return $response;
    }
}
