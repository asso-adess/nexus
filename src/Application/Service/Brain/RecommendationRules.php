<?php

declare(strict_types=1);

namespace App\Application\Service\Brain;

use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Entity\Skill;
use App\Domain\Entity\Theme;
use App\Domain\ReadModel\Brain\Reason;

/**
 * The deterministic rules of the assistance: they read the significant words of a need and match
 * them against theme keywords, article titles and contents, and skill labels. Every match becomes
 * an explained reason; scores only order the results (theme 3, title 2, content 1).
 */
final readonly class RecommendationRules
{
    private const array STOP_WORDS = [
        'avec', 'pour', 'dans', 'sans', 'nous', 'vous', 'leur', 'leurs', 'plus', 'faire', 'besoin', 'cette', 'entre',
        'sont', 'être', 'avoir', 'avons', 'avez', 'comment', 'quels', 'quelles', 'quel', 'quelle', 'tous', 'toutes', 'chez',
        'notre', 'après', 'avant', 'aussi', 'très', 'faut', 'peut', 'doit', 'chaque', 'mais', 'donc', 'ainsi', 'vers', 'sous',
        'after', 'before', 'when', 'must', 'should',
        'with', 'from', 'that', 'this', 'need', 'have', 'what', 'which', 'about', 'their', 'there', 'some',
    ];

    /**
     * Significant words of the need: lower case, at least 4 characters, no stop words (at most 12).
     *
     * @return list<string>
     */
    public function words(string $need): array
    {
        $words = preg_split('/[^\p{L}\p{N}-]+/u', mb_strtolower($need), -1, \PREG_SPLIT_NO_EMPTY) ?: [];
        $words = array_filter($words, static fn (string $word): bool => mb_strlen($word) >= 4 && !\in_array($word, self::STOP_WORDS, true));

        return \array_slice(array_values(array_unique($words)), 0, 12);
    }

    /**
     * Whether two words are the same, or only differ by a short ending ("secouriste" / "secourisme",
     * "accueil" / "accueillir", but not "commune" / "communication").
     */
    public function same(string $a, string $b): bool
    {
        if ($a === $b) {
            return true;
        }
        [$short, $long] = mb_strlen($a) <= mb_strlen($b) ? [$a, $b] : [$b, $a];
        $common = 0;
        while ($common < mb_strlen($short) && mb_substr($short, $common, 1) === mb_substr($long, $common, 1)) {
            ++$common;
        }

        return $common >= 6 && mb_strlen($short) - $common <= 2 && mb_strlen($long) - $common <= 4;
    }

    /**
     * The words of the need that match the keywords (or the code) of the theme.
     *
     * @param list<string> $words
     *
     * @return list<string>
     */
    public function themeMatches(array $words, Theme $theme): array
    {
        $keywords = [...$theme->keywords()->values(), ...explode('-', $theme->code()->value())];

        return $this->matching($words, $keywords);
    }

    /**
     * Reasons to recommend an article for the need, given the themes recognised in it.
     *
     * @param list<string>               $words
     * @param array<string, Theme>       $themes recognised themes, by code
     * @param array<string, list<string>> $themeWords words that recognised each theme, by code
     *
     * @return list<Reason>
     */
    public function articleReasons(KnowledgeArticle $article, array $words, array $themes, array $themeWords, string $language): array
    {
        $reasons = [];
        foreach ($article->themes()->values() as $code) {
            if (isset($themes[$code])) {
                $reasons[] = new Reason('theme', \sprintf('%s (%s)', $themes[$code]->label($language), implode(', ', $themeWords[$code] ?? [])));
            }
        }
        $titleWords = $this->words($article->title()->value());
        foreach ($this->matching($words, $titleWords) as $word) {
            $reasons[] = new Reason('title', $word);
        }
        $contentWords = preg_split('/[^\p{L}\p{N}-]+/u', mb_strtolower($article->content()->value()), -1, \PREG_SPLIT_NO_EMPTY) ?: [];
        foreach ($this->matching(array_diff($words, $this->matching($words, $titleWords)), $contentWords) as $word) {
            $reasons[] = new Reason('content', $word);
        }

        return $reasons;
    }

    /**
     * The word of the need that matches the skill's labels or code, null if none.
     *
     * @param list<string> $words
     */
    public function skillMatch(array $words, Skill $skill): ?string
    {
        $skillWords = $this->words(implode(' ', [$skill->labelFr()->value(), $skill->labelEn()->value(), str_replace('-', ' ', $skill->code()->value())]));

        return $this->matching($words, $skillWords)[0] ?? null;
    }

    /**
     * @param list<Reason> $reasons
     */
    public function score(array $reasons): int
    {
        return array_sum(array_map(static fn (Reason $reason): int => match ($reason->rule) {
            'theme' => 3,
            'title', 'skill' => 2,
            default => 1,
        }, $reasons));
    }

    /**
     * Words of $words matching at least one of $candidates.
     *
     * @param array<string> $words
     * @param array<string> $candidates
     *
     * @return list<string>
     */
    private function matching(array $words, array $candidates): array
    {
        $matches = [];
        foreach ($words as $word) {
            foreach ($candidates as $candidate) {
                if ($this->same($word, mb_strtolower($candidate))) {
                    $matches[] = $word;
                    break;
                }
            }
        }

        return array_values(array_unique($matches));
    }
}
