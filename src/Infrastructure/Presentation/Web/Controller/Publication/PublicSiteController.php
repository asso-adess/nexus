<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Publication;

use App\Application\UseCase\Publication\GetPublicSite\GetPublicSiteRequest;
use App\Application\UseCase\Publication\GetPublicSite\GetPublicSiteUseCase;
use App\Domain\Exception\InvalidValueException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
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
    public function __invoke(string $code, string $language, ?string $category = null, ?string $tag = null, ?string $author = null, #[MapQueryParameter] ?string $q = null, #[MapQueryParameter(options: ['min_range' => 1])] int $page = 1): Response
    {
        try {
            $site = $this->useCase->execute(new GetPublicSiteRequest($code, $language, $category, $tag, $author, $q, $page))->readModel;
        } catch (InvalidValueException) {
            // A search too short or too long: the unfiltered site, with the search to correct.
            $site = $this->useCase->execute(new GetPublicSiteRequest($code, $language, $category, $tag, $author))->readModel;

            return $this->render('publication/site.html.twig', ['site' => $site, 'searchError' => true, 'searched' => $q], new Response(status: Response::HTTP_UNPROCESSABLE_ENTITY));
        }

        return $this->render('publication/site.html.twig', ['site' => $site]);
    }
}
