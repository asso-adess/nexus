<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Account;

use App\Application\UseCase\Account\RegisterAccount\RegisterAccountRequest;
use App\Application\UseCase\Account\RegisterAccount\RegisterAccountUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Account\RegistrationData;
use App\Infrastructure\Presentation\Web\Form\Account\RegistrationType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RegisterController extends AbstractController
{
    public function __construct(
        private readonly RegisterAccountUseCase $useCase,
    ) {}

    #[Route('/inscription', name: 'register', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        $data = new RegistrationData();
        $form = $this->createForm(RegistrationType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->useCase->execute(new RegisterAccountRequest($data->email, $data->displayName, $data->password, $request->getLocale()));
                $this->addFlash('success', 'account.registered');

                return $this->redirectToRoute('login');
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('account/register.html.twig', ['form' => $form], new Response(status: $form->isSubmitted() ? 422 : 200));
    }
}
