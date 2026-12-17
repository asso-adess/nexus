<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Account;

use App\Application\UseCase\Account\VerifySecondFactor\VerifySecondFactorRequest;
use App\Application\UseCase\Account\VerifySecondFactor\VerifySecondFactorUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use App\Infrastructure\Security\Symfony\SecondFactorGate;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * After the password, an account with a second factor gives a code of its authenticator
 * application (or a recovery code) before reaching anything else.
 */
#[IsGranted('ROLE_USER')]
final class SecondFactorChallengeController extends AbstractController
{
    public function __construct(
        private readonly VerifySecondFactorUseCase $useCase,
        private readonly CurrentUser $currentUser,
        private readonly SecondFactorGate $gate,
    ) {}

    #[Route('/connexion/double-authentification', name: 'second_factor_challenge', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        if (!$this->gate->isPending($request)) {
            return $this->redirectToRoute('home');
        }
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('second-factor', $request->request->getString('_token'))) {
            try {
                $this->useCase->execute(new VerifySecondFactorRequest($this->currentUser->id(), $request->request->getString('code')));
                $this->gate->clear($request);

                return $this->redirectToRoute('home');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->render('account/second_factor_challenge.html.twig');
    }
}
