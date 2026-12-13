<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Document;

use App\Domain\Entity\DocumentVersion;

final readonly class DocumentVersionDetails
{
    public function __construct(
        public string $id,
        public int $number,
        public string $status,
        public string $content,
        public string $authorId,
        public string $authorName,
        public \DateTimeImmutable $createdAt,
        public ?\DateTimeImmutable $effectiveFrom,
        public bool $writtenByReader,
    ) {}

    /**
     * @param bool $writtenByReader whether the reader wrote or rewrote it (then they may not approve it)
     */
    public static function of(DocumentVersion $version, string $authorName, bool $writtenByReader): self
    {
        return new self($version->id()->value(), $version->number(), $version->status()->value, $version->content()->value(), $version->authorId()->value(), $authorName, $version->createdAt(), $version->effectiveFrom(), $writtenByReader);
    }
}
