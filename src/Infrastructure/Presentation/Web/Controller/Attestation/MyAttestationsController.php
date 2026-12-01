<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Attestation;

use App\Application\UseCase\Attestation\ListMyAttestations\ListMyAttestationsRequest;
use App\Application\UseCase\Attestation\ListMyAttestations\ListMyAttestationsUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class MyAttestationsController extends AbstractController
{
    public function __construct(
        private readonly ListMyAttestationsUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/mon-espace/attestations', name: 'my_attestations', methods: ['GET'])]
    public function __invoke(): Response
    {
        return $this->render('attestation/mine.html.twig', ['attestations' => $this->useCase->execute(new ListMyAttestationsRequest($this->currentUser->id()))->readModel]);
    }
}
