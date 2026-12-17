<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Controller\Member;

use App\Application\UseCase\Skill\DeclareSkill\DeclareSkillRequest;
use App\Application\UseCase\Skill\DeclareSkill\DeclareSkillUseCase;
use App\Application\UseCase\Skill\ListMemberSkills\ListMemberSkillsRequest;
use App\Application\UseCase\Skill\ListMemberSkills\ListMemberSkillsUseCase;
use App\Application\UseCase\Skill\ListSkills\ListSkillsRequest;
use App\Application\UseCase\Skill\ListSkills\ListSkillsUseCase;
use App\Domain\Exception\DomainException;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * The member's skills and the form declaring a new one.
 */
#[IsGranted('ROLE_USER')]
final class MySkillsController extends AbstractController
{
    public function __construct(
        private readonly ListMemberSkillsUseCase $listMine,
        private readonly ListSkillsUseCase $referential,
        private readonly DeclareSkillUseCase $declare,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/mon-espace/competences', name: 'my_skills', methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('declare-skill', $request->request->getString('_token'))) {
            try {
                $this->declare->execute(new DeclareSkillRequest($this->currentUser->id(), $request->request->getString('skill'), $request->request->getString('level')));
                $this->addFlash('success', 'skill.declared');

                return $this->redirectToRoute('my_skills');
            } catch (DomainException $exception) {
                $this->addFlash('error', $exception->getMessage());
            }
        }

        return $this->render('member/skills.html.twig', [
            'mine' => $this->listMine->execute(new ListMemberSkillsRequest($this->currentUser->id(), $this->currentUser->id()))->readModel,
            'skills' => $this->referential->execute(new ListSkillsRequest())->readModel,
        ]);
    }
}
