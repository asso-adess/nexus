<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Preference;

use App\Application\UseCase\Preference\GetPreferences\GetPreferencesRequest;
use App\Application\UseCase\Preference\GetPreferences\GetPreferencesUseCase;
use App\Application\UseCase\Preference\UpdatePreferences\UpdatePreferencesRequest;
use App\Application\UseCase\Preference\UpdatePreferences\UpdatePreferencesUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Preference\PreferencesData;
use App\Infrastructure\Presentation\Web\Form\Preference\PreferencesType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class PreferencesController extends AbstractController
{
    public function __construct(
        private readonly GetPreferencesUseCase $get,
        private readonly UpdatePreferencesUseCase $update,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/mon-espace/preferences', name: 'preferences', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        $current = $this->get->execute(new GetPreferencesRequest($this->currentUser->id()))->readModel;
        $data = new PreferencesData();
        $data->digestFrequency = $current->digestFrequency;
        $data->quietFrom = $current->quietFrom;
        $data->quietUntil = $current->quietUntil;
        $data->availability = $current->availability;

        $form = $this->createForm(PreferencesType::class, $data);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->update->execute(new UpdatePreferencesRequest($this->currentUser->id(), $data->digestFrequency, $data->quietFrom, $data->quietUntil, $data->availability));
                $this->addFlash('success', 'preference.saved');

                return $this->redirectToRoute('preferences');
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('preference/edit.html.twig', ['form' => $form]);
    }
}
