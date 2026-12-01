<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Root;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Sends a visitor arriving on "/" to the home page in their preferred language.
 */
final class RootRedirectController extends AbstractController
{
    #[Route('/', name: 'root', methods: ['GET'])]
    public function __invoke(Request $request): RedirectResponse
    {
        // French unless the visitor explicitly prefers a language the ecosystem speaks.
        $locale = 'fr';
        foreach ($request->getLanguages() as $language) {
            $primary = strtolower(substr($language, 0, 2));
            if (\in_array($primary, ['fr', 'en'], true)) {
                $locale = $primary;
                break;
            }
        }

        return $this->redirectToRoute('home', ['_locale' => $locale]);
    }
}
