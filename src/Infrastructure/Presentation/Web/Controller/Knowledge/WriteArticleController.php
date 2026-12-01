<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Knowledge;

use App\Application\UseCase\Habilitation\ListMyHabilitations\ListMyHabilitationsRequest;
use App\Application\UseCase\Habilitation\ListMyHabilitations\ListMyHabilitationsUseCase;
use App\Application\UseCase\Knowledge\WriteArticle\WriteArticleRequest;
use App\Application\UseCase\Knowledge\WriteArticle\WriteArticleUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Presentation\Web\Form\Knowledge\ArticleData;
use App\Infrastructure\Presentation\Web\Form\Knowledge\ArticleType;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class WriteArticleController extends AbstractController
{
    public function __construct(
        private readonly ListMyHabilitationsUseCase $habilitations,
        private readonly WriteArticleUseCase $write,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/connaissances/nouvelle', name: 'knowledge_write', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        $structures = [];
        foreach ($this->habilitations->execute(new ListMyHabilitationsRequest($this->currentUser->id()))->readModel as $habilitation) {
            $structures[$habilitation->structureName] = $habilitation->structureId;
        }
        $data = new ArticleData();
        $form = $this->createForm(ArticleType::class, $data, ['structures' => $structures]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $article = $this->write->execute(new WriteArticleRequest($this->currentUser->id(), (string) $data->structure, $data->title, $data->content, $data->level))->readModel;
                $this->addFlash('success', 'knowledge.written');

                return $this->redirectToRoute('knowledge_show', ['id' => $article->id]);
            } catch (DomainException $exception) {
                $form->addError(new FormError($exception->getMessage()));
            }
        }

        return $this->render('knowledge/write.html.twig', ['form' => $form, 'hasStructure' => [] !== $structures]);
    }
}
