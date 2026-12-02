<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Home;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Home page of the ecosystem: presents its components, each one leading to its pages (ADR 0019).
 */
final class HomeController extends AbstractController
{
    public const array COMPONENTS = ['sites', 'back_office', 'connect', 'knowledge', 'crisis', 'brain', 'ai', 'nexus', 'studies'];

    /**
     * Where each component starts. Exercises, studies and AI usage belong to a structure: the network lists them.
     */
    private const array ROUTES = [
        'sites' => 'network_blog',
        'back_office' => 'admin_dashboard',
        'connect' => 'my_space',
        'knowledge' => 'knowledge_list',
        'crisis' => 'structure_list',
        'brain' => 'brain_assist',
        'ai' => 'structure_list',
        'studies' => 'structure_list',
    ];

    private const string SOURCE_CODE = 'https://github.com/asso-adess/nexus';

    #[Route('/', name: 'home', methods: ['GET'])]
    public function __invoke(): Response
    {
        $links = [];
        foreach (self::COMPONENTS as $component) {
            $links[$component] = match (true) {
                'nexus' === $component => self::SOURCE_CODE,
                'back_office' === $component && !$this->isGranted('ROLE_PLATFORM_ADMIN') => $this->generateUrl('structure_list'),
                default => $this->generateUrl(self::ROUTES[$component]),
            };
        }

        return $this->render('home/index.html.twig', ['components' => $links]);
    }
}
