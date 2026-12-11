<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Attestation;

use App\Application\UseCase\Attestation\VerifyAttestation\VerifyAttestationRequest;
use App\Application\UseCase\Attestation\VerifyAttestation\VerifyAttestationUseCase;
use App\Domain\Exception\Attestation\AttestationNotFoundException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Public page: check an attestation from its verification code.
 */
final class VerifyAttestationController extends AbstractController
{
    public function __construct(
        private readonly VerifyAttestationUseCase $useCase,
    ) {}

    #[Route('/attestations/verifier', name: 'attestation_verify', methods: ['GET'])]
    public function __invoke(Request $request): Response
    {
        $code = trim($request->query->getString('code'));
        $attestation = null;
        $unknown = false;
        if ('' !== $code) {
            try {
                $attestation = $this->useCase->execute(new VerifyAttestationRequest($code))->readModel;
            } catch (AttestationNotFoundException) {
                $unknown = true;
            }
        }

        return $this->render('attestation/verify.html.twig', ['code' => $code, 'attestation' => $attestation, 'unknown' => $unknown], new Response(status: $unknown ? 404 : 200));
    }
}
