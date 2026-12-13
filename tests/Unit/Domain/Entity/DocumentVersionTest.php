<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Document;
use App\Domain\Entity\DocumentVersion;
use App\Domain\Exception\Document\InvalidDocumentChangeException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Document\DocumentId;
use App\Domain\ValueObject\Document\DocumentVersionId;
use App\Domain\ValueObject\Document\DocumentVersionStatus;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;
use PHPUnit\Framework\TestCase;

final class DocumentVersionTest extends TestCase
{
    public function testAVersionIsPreparedApprovedBroughtIntoForceThenReplaced(): void
    {
        $version = self::version();
        self::assertSame(DocumentVersionStatus::Preparatory, $version->status());
        $version->revise(new Text('Texte relu.'), AccountId::make('remi'));
        self::assertTrue($version->wasWrittenBy(AccountId::make('chloe')));
        self::assertTrue($version->wasWrittenBy(AccountId::make('remi')), 'Whoever rewrites the text wrote it too.');
        self::assertFalse($version->wasWrittenBy(AccountId::make('marc')));

        $version->approve(AccountId::make('marc'));
        self::assertSame('marc', $version->approvedBy()?->value());
        self::assertNull($version->effectiveFrom());
        $version->bringIntoForce(new \DateTimeImmutable('2026-12-20'));
        self::assertEquals(new \DateTimeImmutable('2026-12-20'), $version->effectiveFrom());
        $version->replace();

        self::assertSame(DocumentVersionStatus::Replaced, $version->status());
        self::assertSame('Texte relu.', $version->content()->value(), 'Nothing is erased.');
    }

    public function testAnApprovedVersionIsFrozen(): void
    {
        $version = self::version();
        $version->approve(AccountId::make('marc'));

        $this->expectException(InvalidDocumentChangeException::class);
        $version->revise(new Text('Changer un texte approuvé.'), AccountId::make('chloe'));
    }

    public function testAPreparatoryVersionIsApprovedBeforeComingIntoForce(): void
    {
        $this->expectException(InvalidDocumentChangeException::class);
        self::version()->bringIntoForce(new \DateTimeImmutable());
    }

    public function testAnArchivedOrReplacedVersionDoesNotMoveAnyMore(): void
    {
        $archived = self::version();
        $archived->archive();
        try {
            $archived->approve(AccountId::make('marc'));
            self::fail('An archived version is not approved.');
        } catch (InvalidDocumentChangeException) {
        }

        $replaced = self::version();
        $replaced->approve(AccountId::make('marc'));
        $replaced->bringIntoForce(new \DateTimeImmutable());
        $replaced->replace();
        $this->expectException(InvalidDocumentChangeException::class);
        $replaced->archive();
    }

    public function testTheDocumentNumbersItsVersionsAndKnowsTheOneInForce(): void
    {
        $document = new Document(DocumentId::make('doc'), StructureId::make('fr'), new Label('CH-01'), new Label('Charte'), null, AccountId::make('chloe'), new \DateTimeImmutable());
        self::assertSame(1, $document->takeNextVersionNumber());
        self::assertSame(2, $document->takeNextVersionNumber());

        $document->versionBroughtIntoForce(2);
        $document->versionLeftForce(1);
        self::assertSame(2, $document->inForceVersionNumber(), 'Another version leaving force changes nothing.');
        $document->versionLeftForce(2);
        self::assertNull($document->inForceVersionNumber());

        $document->rename(new Label('CH-02'), new Label('Charte des bénévoles'), new Label('Charte'));
        self::assertSame('doc', $document->id()->value(), 'The identifier is stable.');
        self::assertSame('CH-02', $document->reference()->value());
    }

    private static function version(): DocumentVersion
    {
        return new DocumentVersion(DocumentVersionId::make('v1'), DocumentId::make('doc'), 1, new Text('Texte fictif.'), AccountId::make('chloe'), new \DateTimeImmutable('2026-12-01'));
    }
}
