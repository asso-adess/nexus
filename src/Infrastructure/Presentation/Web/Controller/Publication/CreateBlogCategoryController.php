<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Publication;

use App\Application\UseCase\Publication\CreateBlogCategory\CreateBlogCategoryRequest;
use App\Application\UseCase\Publication\CreateBlogCategory\CreateBlogCategoryUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Publication\BlogCategoryData;
use App\Infrastructure\Presentation\Web\Form\Publication\BlogCategoryType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * An administrator of the structure adds a category to its blog (form of the publications page).
 */
#[IsGranted('ROLE_USER')]
final class CreateBlogCategoryController extends AbstractController
{
    public function __construct(
        private readonly CreateBlogCategoryUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/structures/{id}/blog-categories', name: 'blog_category_create', methods: ['POST'])]
    public function __invoke(string $id, Request $request): RedirectResponse
    {
        // The name fields are the structure's languages; the use case checks them.
        $submitted = $request->request->all('blog_category');
        $codes = \is_array($submitted['names'] ?? null) ? array_map(strval(...), array_keys($submitted['names'])) : [];
        $data = new BlogCategoryData();
        $form = $this->createForm(BlogCategoryType::class, $data, ['languages' => array_combine($codes, $codes)]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->useCase->execute(new CreateBlogCategoryRequest($this->currentUser->id(), $id, array_map(strval(...), $data->names), $data->slug));
                $this->addFlash('success', 'publication.category_created');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        } else {
            $this->addFlash('error', 'publication.category_invalid');
        }

        return $this->redirectToRoute('structure_publications', ['id' => $id]);
    }
}
