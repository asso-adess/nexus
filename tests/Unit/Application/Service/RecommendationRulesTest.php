<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Service;

use App\Application\Service\Brain\RecommendationRules;
use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Entity\Skill;
use App\Domain\Entity\Theme;
use App\Domain\ReadModel\Brain\Reason;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Knowledge\DiffusionLevel;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\KeywordList;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Shared\SlugList;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Skill\SkillId;
use App\Domain\ValueObject\Structure\StructureId;
use App\Domain\ValueObject\Theme\ThemeId;
use PHPUnit\Framework\TestCase;

final class RecommendationRulesTest extends TestCase
{
    public function testTheNeedIsReadAsSignificantWords(): void
    {
        $rules = new RecommendationRules();
        self::assertSame(['accueillir', 'sinistrés', 'crue', 'secouristes'], $rules->words('Nous avons besoin pour accueillir des sinistrés après une crue, avec des secouristes.'));
        self::assertTrue($rules->same('secouristes', 'secourisme'));
        self::assertFalse($rules->same('commune', 'communication'));
    }

    public function testEachRecommendationIsExplained(): void
    {
        $rules = new RecommendationRules();
        $words = $rules->words('Accueillir des sinistrés après une crue, avec des secouristes');
        $theme = new Theme(ThemeId::make('t'), new Slug('inondation'), new Label('Inondation'), new Label('Flood'), new KeywordList(['crue', 'digue']), new \DateTimeImmutable());
        self::assertSame(['crue'], $rules->themeMatches($words, $theme));

        $article = new KnowledgeArticle(KnowledgeArticleId::make('a'), StructureId::make('s'), AccountId::make('x'), new Label('Accueillir les sinistrés'), new Text('Prévoir des couvertures et des secouristes.'), DiffusionLevel::Members, new \DateTimeImmutable());
        $article->classify(new SlugList(['inondation']), new \DateTimeImmutable());
        $reasons = $rules->articleReasons($article, $words, ['inondation' => $theme], ['inondation' => ['crue']], 'fr');
        self::assertEquals([
            new Reason('theme', 'Inondation (crue)'),
            new Reason('title', 'accueillir'),
            new Reason('title', 'sinistrés'),
            new Reason('content', 'secouristes'),
        ], $reasons);
        self::assertSame(8, $rules->score($reasons));

        $skill = new Skill(SkillId::make('k'), new Slug('premiers-secours'), new Label('Secourisme'), new Label('First aid'), new \DateTimeImmutable());
        self::assertSame('secouristes', $rules->skillMatch($words, $skill));
    }
}
