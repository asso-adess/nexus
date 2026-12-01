<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Application\UseCase\Structure\CreateStructure\CreateStructureRequest;
use App\Application\UseCase\Structure\CreateStructure\CreateStructureUseCase;

/**
 * Builds the ADESS network: ADESS International and national associations.
 */
final readonly class StructureFactory
{
    public function __construct(
        private CreateStructureUseCase $createStructure,
    ) {}

    /**
     * @return array{international: string, france: string, belgium: string}
     */
    public function network(): array
    {
        $international = $this->createStructure->execute(new CreateStructureRequest('ADESS-INT', 'ADESS International', 'international', ['en', 'fr']))->readModel->id;
        $france = $this->createStructure->execute(new CreateStructureRequest('ADESS-FR', 'ADESS France', 'national', ['fr'], 'FR', $international))->readModel->id;
        $belgium = $this->createStructure->execute(new CreateStructureRequest('ADESS-BE', 'ADESS Belgique', 'national', ['fr', 'nl'], 'BE', $international))->readModel->id;

        return ['international' => $international, 'france' => $france, 'belgium' => $belgium];
    }
}
