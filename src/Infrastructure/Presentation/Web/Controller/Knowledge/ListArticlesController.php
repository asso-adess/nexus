<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Knowledge;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Knowledge base: the KnowledgeSearch Live Component lists and searches the articles the visitor
 * may read (public ones for anonymous visitors).
 */
final class ListArticlesController extends AbstractController
{
    #[Route('/connaissances', name: 'knowledge_list', methods: ['GET'])]
    public function __invoke(): Response
    {
        return $this->render('knowledge/list.html.twig');
    }
}
