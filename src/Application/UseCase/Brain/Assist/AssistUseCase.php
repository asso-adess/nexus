<?php

declare(strict_types=1);

namespace App\Application\UseCase\Brain\Assist;

use App\Application\Service\Brain\RecommendationRules;
use App\Application\Service\Knowledge\KnowledgeAccess;
use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\Account;
use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Entity\Theme;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\HabilitationRepositoryInterface;
use App\Domain\Port\Repository\KnowledgeArticleRepositoryInterface;
use App\Domain\Port\Repository\SkillRepositoryInterface;
use App\Domain\Port\Repository\ThemeRepositoryInterface;
use App\Domain\ReadModel\Brain\AssistanceReport;
use App\Domain\ReadModel\Brain\Reason;
use App\Domain\ReadModel\Brain\Recommendation;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Knowledge\ArticleStatus;

/**
 * A coordinator describes a need and gets explained recommendations of validated articles and of
 * members holding a verified skill, computed by deterministic rules (no AI).
 *
 * @implements UseCaseInterface<AssistRequest, AssistResponse>
 */
final readonly class AssistUseCase implements UseCaseInterface
{
    private const int LIMIT = 10;

    public function __construct(
        private AccessControl $accessControl,
        private KnowledgeAccess $knowledgeAccess,
        private RecommendationRules $rules,
        private ThemeRepositoryInterface $themes,
        private KnowledgeArticleRepositoryInterface $articles,
        private SkillRepositoryInterface $skills,
        private AccountRepositoryInterface $accounts,
        private HabilitationRepositoryInterface $habilitations,
    ) {}

    /**
     * @param AssistRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): AssistResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $this->requireCoordinator($actor);
        $need = trim($request->need);
        if ('' === $need || mb_strlen($need) > 2000) {
            throw new InvalidValueException('Describe the need in 1 to 2000 characters.');
        }
        $words = $this->rules->words($need);

        /** @var array<string, Theme> $themes */
        $themes = [];
        $themeWords = [];
        foreach ($this->themes->all() as $theme) {
            $matches = $this->rules->themeMatches($words, $theme);
            if ([] !== $matches) {
                $themes[$theme->code()->value()] = $theme;
                $themeWords[$theme->code()->value()] = $matches;
            }
        }

        return new AssistResponse(new AssistanceReport(
            $words,
            array_values(array_map(static fn (Theme $theme): string => $theme->label($request->language)->value(), $themes)),
            $this->articles($actor, $words, $themes, $themeWords, $request->language),
            $this->members($actor, $words, $request->language),
        ));
    }

    /**
     * @param list<string>                $words
     * @param array<string, Theme>        $themes
     * @param array<string, list<string>> $themeWords
     *
     * @return list<Recommendation>
     */
    private function articles(Account $actor, array $words, array $themes, array $themeWords, string $language): array
    {
        /** @var array<string, KnowledgeArticle> $candidates */
        $candidates = [];
        foreach ($themes as $theme) {
            foreach ($this->articles->search(null, null, $theme->code()) as $article) {
                $candidates[$article->id()->value()] = $article;
            }
        }
        foreach ($words as $word) {
            foreach ($this->articles->search($word, null, null, 50) as $article) {
                $candidates[$article->id()->value()] = $article;
            }
        }
        $recommendations = [];
        foreach ($this->knowledgeAccess->readable($actor, array_values($candidates)) as $article) {
            if (ArticleStatus::Validated !== $article->status()) {
                continue;
            }
            $reasons = $this->rules->articleReasons($article, $words, $themes, $themeWords, $language);
            if ([] !== $reasons) {
                $recommendations[] = new Recommendation($article->id()->value(), $article->title()->value(), $this->rules->score($reasons), $reasons);
            }
        }

        return self::best($recommendations);
    }

    /**
     * @param list<string> $words
     *
     * @return list<Recommendation>
     *
     * @throws AccountNotFoundException
     * @throws InvalidValueException
     */
    private function members(Account $actor, array $words, string $language): array
    {
        /** @var array<string, list<Reason>> $reasons */
        $reasons = [];
        foreach ($this->skills->allSkills() as $skill) {
            if (null === $this->rules->skillMatch($words, $skill)) {
                continue;
            }
            foreach ($this->skills->verifiedHolders($skill->id()) as $holding) {
                if ($this->accessControl->supervises($actor, $holding->accountId())) {
                    $reasons[$holding->accountId()->value()][] = new Reason('skill', $skill->label($language)->value());
                }
            }
        }
        $recommendations = [];
        foreach ($reasons as $accountId => $memberReasons) {
            $account = $this->accounts->get(AccountId::make((string) $accountId));
            if ($account->isActive()) {
                $recommendations[] = new Recommendation((string) $accountId, $account->displayName()->value(), $this->rules->score($memberReasons), $memberReasons);
            }
        }

        return self::best($recommendations);
    }

    /**
     * @throws ActionNotAllowedException
     */
    private function requireCoordinator(Account $actor): void
    {
        if ($actor->isPlatformAdmin()) {
            return;
        }
        foreach ($this->habilitations->ofAccount($actor->id()) as $habilitation) {
            if ($habilitation->role()->includes(HabilitationRole::Coordinator)) {
                return;
            }
        }

        throw ActionNotAllowedException::missingRole(HabilitationRole::Coordinator->value);
    }

    /**
     * @param list<Recommendation> $recommendations
     *
     * @return list<Recommendation>
     */
    private static function best(array $recommendations): array
    {
        usort($recommendations, static fn (Recommendation $a, Recommendation $b): int => [$b->score, $a->label] <=> [$a->score, $b->label]);

        return \array_slice($recommendations, 0, self::LIMIT);
    }
}
