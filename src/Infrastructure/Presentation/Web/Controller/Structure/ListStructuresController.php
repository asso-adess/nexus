<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Structure;

use App\Application\UseCase\Structure\ListStructures\ListStructuresRequest;
use App\Application\UseCase\Structure\ListStructures\ListStructuresUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ListStructuresController extends AbstractController
{
    public function __construct(
        private readonly ListStructuresUseCase $useCase,
    ) {}

    #[Route('/reseau', name: 'structure_list', methods: ['GET'])]
    public function __invoke(): Response
    {
        return $this->render('structure/list.html.twig', [
            'structures' => $this->useCase->execute(new ListStructuresRequest())->readModel,
        ]);
    }
}
