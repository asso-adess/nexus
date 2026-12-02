<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Admin;

use App\Application\UseCase\Theme\CreateTheme\CreateThemeRequest;
use App\Application\UseCase\Theme\CreateTheme\CreateThemeUseCase;
use App\Application\UseCase\Theme\ListThemes\ListThemesRequest;
use App\Application\UseCase\Theme\ListThemes\ListThemesUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Theme\ThemeData;
use App\Infrastructure\Presentation\Web\Form\Theme\ThemeType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * The master referential of themes, managed by platform administrators.
 */
#[IsGranted('ROLE_PLATFORM_ADMIN')]
final class ThemesController extends AbstractController
{
    public function __construct(
        private readonly ListThemesUseCase $list,
        private readonly CreateThemeUseCase $create,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/admin/thematiques', name: 'admin_themes', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        $data = new ThemeData();
        $form = $this->createForm(ThemeType::class, $data);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->create->execute(new CreateThemeRequest($this->currentUser->id(), $data->code, $data->labelFr, $data->labelEn, (string) $data->keywords));
                $this->addFlash('success', 'theme.created');

                return $this->redirectToRoute('admin_themes');
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('admin/themes.html.twig', ['themes' => $this->list->execute(new ListThemesRequest())->readModel, 'form' => $form]);
    }
}
