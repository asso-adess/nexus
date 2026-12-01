<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Home;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Home page of the ecosystem: presents its components (ADR 0019).
 */
final class HomeController extends AbstractController
{
    public const array COMPONENTS = ['sites', 'back_office', 'connect', 'knowledge', 'crisis', 'brain', 'ai', 'nexus', 'studies'];

    #[Route('/', name: 'home', methods: ['GET'])]
    public function __invoke(): Response
    {
        return $this->render('home/index.html.twig', ['components' => self::COMPONENTS]);
    }
}
