<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Fixtures;

use App\Application\UseCase\Publication\CreateBlogCategory\CreateBlogCategoryRequest;
use App\Application\UseCase\Publication\CreateBlogCategory\CreateBlogCategoryUseCase;
use App\Application\UseCase\Publication\EditPublication\EditPublicationRequest;
use App\Application\UseCase\Publication\EditPublication\EditPublicationUseCase;
use App\Application\UseCase\Publication\MovePublication\MovePublicationRequest;
use App\Application\UseCase\Publication\MovePublication\MovePublicationUseCase;
use App\Application\UseCase\Publication\PublishPublication\PublishPublicationRequest;
use App\Application\UseCase\Publication\PublishPublication\PublishPublicationUseCase;
use App\Application\UseCase\Publication\WritePublication\WritePublicationRequest;
use App\Application\UseCase\Publication\WritePublication\WritePublicationUseCase;
use App\Domain\Exception\DomainException;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

/**
 * Demo of the awareness blog: categories of the French and Belgian blogs, tagged articles, and the
 * editorial workflow (an article in review, a scheduled one, a revised one with its history).
 */
final class BlogFixtures extends Fixture implements DependentFixtureInterface
{
    /**
     * Categories of the French blog: slug => name.
     */
    private const array FRENCH_CATEGORIES = [
        'prevention' => 'Prévention',
        'premiers-secours' => 'Premiers secours',
        'climat' => 'Climat et catastrophes',
        'vie-associative' => 'Vie associative',
    ];

    /**
     * Articles of the French blog: [title, category slug, tags, text, meta description].
     */
    private const array FRENCH_ARTICLES = [
        ['Les 3 gestes qui sauvent : alerter, masser, défibriller', 'premiers-secours', ['secours', 'arret-cardiaque', 'formation'], "Chaque année en France, 40 000 personnes meurent d'un arrêt cardiaque. Moins d'une victime sur dix survit, faute de témoins formés.\n\nAlerter le 15 ou le 112, masser le thorax au centre de la poitrine, utiliser un défibrillateur dès qu'il arrive : trois gestes simples qui doublent les chances de survie.\n\nNos bénévoles forment gratuitement le public chaque premier samedi du mois.", 'Alerter, masser, défibriller : les trois gestes simples qui doublent les chances de survie face à un arrêt cardiaque.'],
        ['Canicule : protéger les personnes isolées', 'climat', ['canicule', 'solidarite', 'seniors'], "Les épisodes de forte chaleur se multiplient. Les personnes âgées et isolées sont les premières exposées.\n\nBuvez régulièrement, fermez les volets le jour, aérez la nuit et prenez des nouvelles de vos voisins.\n\nNos équipes organisent des appels de convivialité pendant toute la période de vigilance.", 'Forte chaleur : les bons réflexes et la chaîne de solidarité pour protéger les personnes âgées et isolées.'],
        ['Inondations : préparer son kit d\'urgence', 'prevention', ['inondation', 'kit-urgence', 'famille'], "Lampe torche, radio à piles, eau potable pour trois jours, copies des papiers importants, médicaments : un kit prêt à l'emploi fait gagner un temps précieux.\n\nRangez-le en hauteur et vérifiez-le chaque saison.", 'Les éléments essentiels d\'un kit d\'urgence familial pour faire face à une inondation.'],
        ['Sensibiliser les enfants aux risques domestiques', 'prevention', ['ecole', 'enfants', 'formation'], "Brûlures, chutes, intoxications : la plupart des accidents de la vie courante des enfants surviennent à la maison.\n\nNos ateliers en classe apprennent aux élèves de 6 à 10 ans à reconnaître les dangers et à appeler les secours.", 'Nos ateliers en classe apprennent aux enfants à repérer les dangers de la maison et à alerter les secours.'],
        ['Devenir bénévole : une soirée d\'accueil chaque mois', 'vie-associative', ['benevolat', 'engagement'], "Vous avez quelques heures par mois ? Rejoignez nos équipes de sensibilisation.\n\nChaque premier mardi, nous présentons nos missions, nos formations et le parcours du bénévole.", 'Rejoignez les équipes de sensibilisation : présentation des missions chaque premier mardi du mois.'],
    ];

    public function __construct(
        private readonly DemoDirectory $directory,
        private readonly CreateBlogCategoryUseCase $createCategory,
        private readonly WritePublicationUseCase $writePublication,
        private readonly PublishPublicationUseCase $publishPublication,
        private readonly MovePublicationUseCase $movePublication,
        private readonly EditPublicationUseCase $editPublication,
    ) {}

    public function getDependencies(): array
    {
        return [NetworkFixtures::class];
    }

    /**
     * @throws DomainException
     */
    public function load(ObjectManager $manager): void
    {
        $france = $this->directory->structure('ADESS-FR');
        $admin = $this->directory->account(DemoDirectory::STRUCTURE_ADMIN);
        $coordinator = $this->directory->account(DemoDirectory::COORDINATOR);
        $categories = [];
        foreach (self::FRENCH_CATEGORIES as $slug => $name) {
            $categories[$slug] = $this->createCategory->execute(new CreateBlogCategoryRequest($admin, $france, ['fr' => $name], $slug))->readModel->id;
        }
        foreach (self::FRENCH_ARTICLES as [$title, $category, $tags, $text, $description]) {
            $id = $this->writePublication->execute(new WritePublicationRequest($coordinator, $france, 'fr', $title, $text, metaDescription: $description, categoryId: $categories[$category], tags: $tags))->readModel->id;
            $this->publishPublication->execute(new PublishPublicationRequest($admin, $id));
        }

        $this->workflow($france, $coordinator, $admin, $categories);

        $belgium = $this->directory->structure('ADESS-BE');
        $belgianAdmin = $this->directory->account(DemoDirectory::BELGIAN_ADMIN);
        $this->createCategory->execute(new CreateBlogCategoryRequest($belgianAdmin, $belgium, ['fr' => 'Prévention', 'nl' => 'Preventie'], 'prevention'));
    }

    /**
     * @param array<string, string> $categories
     *
     * @throws DomainException
     */
    private function workflow(string $france, string $coordinator, string $admin, array $categories): void
    {
        $review = $this->writePublication->execute(new WritePublicationRequest($coordinator, $france, 'fr', 'Tempêtes : sécuriser son logement', "Rentrez le mobilier de jardin, fermez les volets et évitez les déplacements pendant l'alerte.", categoryId: $categories['climat'], tags: ['tempete']))->readModel->id;
        $this->movePublication->execute(new MovePublicationRequest($coordinator, $review, 'submit'));

        $scheduled = $this->writePublication->execute(new WritePublicationRequest($coordinator, $france, 'fr', 'Journée mondiale des premiers secours', "Le deuxième samedi de septembre, nos équipes proposent des initiations gratuites dans toute la France.", categoryId: $categories['premiers-secours'], tags: ['secours', 'formation']))->readModel->id;
        $this->movePublication->execute(new MovePublicationRequest($admin, $scheduled, 'schedule', new \DateTimeImmutable('+7 days 08:00')->format(\DATE_ATOM)));

        $revised = $this->writePublication->execute(new WritePublicationRequest($coordinator, $france, 'fr', 'Monoxyde de carbone : attention', 'Faites vérifier vos appareils de chauffage.', categoryId: $categories['prevention'], tags: ['chauffage']))->readModel->id;
        $this->editPublication->execute(new EditPublicationRequest($coordinator, $revised, 'Monoxyde de carbone : un danger invisible', "Le monoxyde de carbone est inodore et mortel. Faites vérifier chaque année vos appareils de chauffage, aérez votre logement et installez un détecteur.\n\nMaux de tête, nausées, vertiges ? Sortez, aérez et appelez le 15.", categoryId: $categories['prevention'], tags: ['chauffage', 'hiver']));
        $this->publishPublication->execute(new PublishPublicationRequest($admin, $revised));
    }
}
