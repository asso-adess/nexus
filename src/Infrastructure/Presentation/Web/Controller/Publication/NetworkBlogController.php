<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Publication;

use App\Application\UseCase\Publication\GetNetworkBlog\GetNetworkBlogRequest;
use App\Application\UseCase\Publication\GetNetworkBlog\GetNetworkBlogUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

/**
 * The blog of the whole network, filterable by country and language (public).
 */
final class NetworkBlogController extends AbstractController
{
    public function __construct(
        private readonly GetNetworkBlogUseCase $useCase,
    ) {}

    #[Route('/blog', name: 'network_blog', methods: ['GET'])]
    public function __invoke(#[MapQueryParameter(filter: \FILTER_VALIDATE_REGEXP, options: ['regexp' => '/^[A-Za-z]{2}$/'])] ?string $country = null, #[MapQueryParameter(filter: \FILTER_VALIDATE_REGEXP, options: ['regexp' => '/^[a-z]{2,3}$/'])] ?string $language = null): Response
    {
        return $this->render('publication/network.html.twig', ['blog' => $this->useCase->execute(new GetNetworkBlogRequest($country, $language))->readModel]);
    }
}
