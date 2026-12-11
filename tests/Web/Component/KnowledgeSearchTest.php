<?php

declare(strict_types=1);

namespace App\Tests\Web\Component;

use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Port\Repository\KnowledgeArticleRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Knowledge\ArticleStatus;
use App\Domain\ValueObject\Knowledge\ArticleDecisionKind;
use App\Domain\ValueObject\Knowledge\DiffusionLevel;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;
use App\Infrastructure\Presentation\Web\Component\KnowledgeSearch;
use App\Tests\Api\DatabaseResetTrait;
use App\Tests\Support\AccountFactory;
use App\Tests\Support\StructureFactory;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Uid\Uuid;
use Symfony\UX\LiveComponent\Test\InteractsWithLiveComponents;

final class KnowledgeSearchTest extends KernelTestCase
{
    use DatabaseResetTrait;
    use InteractsWithLiveComponents;

    public function testItSearchesLiveAmongReadableArticles(): void
    {
        self::bootKernel();
        $structures = self::getContainer()->get(StructureFactory::class); // @phpstan-ignore symfonyContainer.serviceNotFound
        \assert($structures instanceof StructureFactory);
        $accounts = self::getContainer()->get(AccountFactory::class); // @phpstan-ignore symfonyContainer.serviceNotFound
        \assert($accounts instanceof AccountFactory);
        $france = $structures->network()['france'];
        $author = $accounts->create('lea@adess.test', 'Léa');
        $accounts->create('bob@adess.test', 'Bob');
        $this->article($france, $author, 'Crue centennale', 'Évacuer les rez-de-chaussée', DiffusionLevel::Public);
        $this->article($france, $author, 'Canicule', 'Hydrater les personnes isolées', DiffusionLevel::Public);
        $this->article($france, $author, 'Crue : astreinte interne', 'Numéros', DiffusionLevel::Structure);

        $component = $this->createLiveComponent(KnowledgeSearch::class)->actingAs($accounts->securityUser('bob@adess.test'));
        self::assertStringContainsString('2 fiche(s)', $component->render()->toString());

        $component->set('q', 'CRUE');
        $html = $component->render()->toString();
        self::assertStringContainsString('Crue centennale', $html);
        self::assertStringNotContainsString('Canicule', $html);
        self::assertStringNotContainsString('astreinte interne', $html);

        $component->set('q', 'personnes isolées');
        self::assertStringContainsString('Canicule', $component->render()->toString());
    }

    private function article(string $structureId, string $authorId, string $title, string $content, DiffusionLevel $level): void
    {
        $article = new KnowledgeArticle(KnowledgeArticleId::make(Uuid::v7()->toRfc4122()), StructureId::make($structureId), AccountId::make($authorId), new Label($title), new Text($content), $level, new \DateTimeImmutable());
        $article->setStatus(ArticleStatus::Validated);
        if ($level->goesBeyondItsStructure()) {
            $article->decide(ArticleDecisionKind::DiffusionAuthorised, new \DateTimeImmutable());
        }
        self::getContainer()->get(KnowledgeArticleRepositoryInterface::class)->save($article);
    }
}
