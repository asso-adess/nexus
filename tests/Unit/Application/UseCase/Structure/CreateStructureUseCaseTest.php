<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\UseCase\Structure;

use App\Application\UseCase\Structure\CreateStructure\CreateStructureRequest;
use App\Application\UseCase\Structure\CreateStructure\CreateStructureUseCase;
use App\Domain\Entity\Structure;
use App\Domain\Exception\Structure\InvalidStructureHierarchyException;
use App\Domain\Exception\Structure\StructureAlreadyExistsException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageList;
use App\Domain\ValueObject\Structure\StructureCode;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class CreateStructureUseCaseTest extends TestCase
{
    public function testItCreatesTheInternationalStructure(): void
    {
        $repository = $this->createMock(StructureRepositoryInterface::class);
        $repository->method('findInternational')->willReturn(null);
        $repository->expects(self::once())->method('save');

        $structure = $this->useCase($repository)->execute(new CreateStructureRequest('ADESS-INT', 'ADESS International', 'international', ['en', 'fr']))->readModel;

        self::assertSame('international', $structure->type);
        self::assertSame('en', $structure->defaultLanguage);
        self::assertNull($structure->parentId);
    }

    public function testThereIsOnlyOneInternationalStructure(): void
    {
        $repository = $this->createStub(StructureRepositoryInterface::class);
        $repository->method('findInternational')->willReturn(self::international());

        $this->expectException(StructureAlreadyExistsException::class);
        $this->useCase($repository)->execute(new CreateStructureRequest('ADESS-INT2', 'Other', 'international', ['en']));
    }

    public function testANationalAssociationNeedsACountryAndTheInternationalParent(): void
    {
        $international = self::international();
        $repository = $this->createStub(StructureRepositoryInterface::class);
        $repository->method('get')->willReturn($international);

        $france = $this->useCase($repository)->execute(new CreateStructureRequest('ADESS-FR', 'ADESS France', 'national', ['fr'], 'FR', 'int'))->readModel;
        self::assertSame('int', $france->parentId);
        self::assertSame('FR', $france->country);

        $this->expectException(InvalidStructureHierarchyException::class);
        $this->useCase($repository)->execute(new CreateStructureRequest('ADESS-BE', 'ADESS Belgique', 'national', ['fr'], null, 'int'));
    }

    private function useCase(StructureRepositoryInterface $repository): CreateStructureUseCase
    {
        $ids = $this->createStub(IdGeneratorInterface::class);
        $ids->method('generate')->willReturn('new-id');
        $validator = $this->createStub(IdValidatorInterface::class);
        $validator->method('isValid')->willReturn(true);
        $clock = $this->createStub(ClockInterface::class);
        $clock->method('now')->willReturn(new \DateTimeImmutable('2026-12-01'));

        return new CreateStructureUseCase($repository, $ids, $validator, $clock);
    }

    private static function international(): Structure
    {
        return Structure::international(StructureId::make('int'), new StructureCode('ADESS-INT'), new Label('ADESS International'), new LanguageList(['en', 'fr']), new \DateTimeImmutable());
    }
}
