<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Media\InvalidMediaException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Media\ImageFacts;
use App\Domain\ValueObject\Media\MediaId;
use App\Domain\ValueObject\Media\MediaType;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * An image of a structure's media library, used as the cover or in the content of its articles,
 * with the alternative text read to people who cannot see it.
 */
final class Media
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    public const int MAX_BYTES = 5 * 1024 * 1024;

    private function __construct(
        private MediaId $id,
        private StructureId $structureId,
        private string $storageKey,
        private Label $fileName,
        private MediaType $type,
        private int $bytes,
        private int $width,
        private int $height,
        private Label $alt,
        private AccountId $uploadedBy,
        private \DateTimeImmutable $createdAt,
    ) {}

    /**
     * Checks an uploaded file before it is stored: an image of an accepted type, at most 5 MB.
     *
     * @throws InvalidMediaException
     */
    public static function accept(int $bytes, ?ImageFacts $facts): MediaType
    {
        if ($bytes <= 0 || $bytes > self::MAX_BYTES) {
            throw InvalidMediaException::tooLarge(self::MAX_BYTES);
        }
        if (null === $facts) {
            throw InvalidMediaException::notAnImage();
        }
        $type = MediaType::tryFrom($facts->mimeType);
        if (null === $type || $facts->width < 1 || $facts->height < 1) {
            throw InvalidMediaException::notAnImage();
        }

        return $type;
    }

    public static function upload(MediaId $id, StructureId $structureId, string $storageKey, Label $fileName, MediaType $type, int $bytes, ImageFacts $facts, Label $alt, AccountId $uploadedBy, \DateTimeImmutable $now): self
    {
        return new self($id, $structureId, $storageKey, $fileName, $type, $bytes, $facts->width, $facts->height, $alt, $uploadedBy, $now);
    }

    public function describe(Label $alt): void
    {
        $this->alt = $alt;
    }

    public function belongsTo(StructureId $structureId): bool
    {
        return $this->structureId->equals($structureId);
    }

    public function id(): MediaId
    {
        return $this->id;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function storageKey(): string
    {
        return $this->storageKey;
    }

    public function fileName(): Label
    {
        return $this->fileName;
    }

    public function type(): MediaType
    {
        return $this->type;
    }

    public function bytes(): int
    {
        return $this->bytes;
    }

    public function width(): int
    {
        return $this->width;
    }

    public function height(): int
    {
        return $this->height;
    }

    public function alt(): Label
    {
        return $this->alt;
    }

    public function uploadedBy(): AccountId
    {
        return $this->uploadedBy;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
