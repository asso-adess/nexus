<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use App\Application\UseCase\Structure\CreateStructure\CreateStructureRequest;
use App\Application\UseCase\Structure\CreateStructure\CreateStructureUseCase;
use Behat\Behat\Context\Context;
use Behat\Gherkin\Node\TableNode;
use Behat\Step\Given;

/**
 * Builds the ADESS network. Each structure id is remembered as
 * {structure_<CODE>} (dashes become underscores), e.g. {structure_ADESS_FR}.
 */
final readonly class OrganisationContext implements Context
{
    public function __construct(
        private CreateStructureUseCase $createStructure,
        private SharedStorage $storage,
    ) {}

    #[Given('le réseau suivant existe :')]
    public function theNetworkExists(TableNode $table): void
    {
        $internationalId = null;
        foreach ($table->getColumnsHash() as $row) {
            $international = 'internationale' === $row['type'];
            $structure = $this->createStructure->execute(new CreateStructureRequest(
                $row['code'],
                $row['nom'],
                $international ? 'international' : 'national',
                array_map('trim', explode(',', $row['langues'])),
                $international ? null : $row['pays'],
                $international ? null : $internationalId,
            ))->readModel;
            if ($international) {
                $internationalId = $structure->id;
            }
            $this->storage->set(self::key($row['code']), $structure->id);
        }
    }

    public static function key(string $code): string
    {
        return 'structure_'.str_replace('-', '_', strtoupper($code));
    }
}
