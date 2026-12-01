<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Brain;

use App\Application\UseCase\Brain\Assist\AssistRequest;
use App\Application\UseCase\Brain\Assist\AssistUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Brain\NeedData;
use App\Infrastructure\Presentation\Web\Form\Brain\NeedType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * ADESS Brain: rule-based assistance for coordinators.
 */
#[IsGranted('ROLE_USER')]
final class AssistController extends AbstractController
{
    public function __construct(
        private readonly AssistUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/cerveau', name: 'brain_assist', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        $data = new NeedData();
        $form = $this->createForm(NeedType::class, $data);
        $form->handleRequest($request);
        $report = null;
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $report = $this->useCase->execute(new AssistRequest($this->currentUser->id(), $data->need, $request->getLocale()))->readModel;
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('brain/assist.html.twig', ['form' => $form, 'report' => $report]);
    }
}
