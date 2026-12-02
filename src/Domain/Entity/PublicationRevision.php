<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Publication\PublicationRevisionId;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Publication\ContentBlocks;

/**
 * A version of an article's title and content, kept each time it is written, revised or restored
 * (numbered from 1).
 */
final class PublicationRevision
{
    private function __construct(
        private PublicationRevisionId $id,
        private PublicationId $publicationId,
        private int $number,
        private Label $title,
        private ContentBlocks $content,
        private AccountId $editorId,
        private \DateTimeImmutable $createdAt,
    ) {}

    public static function of(PublicationRevisionId $id, Publication $publication, int $number, AccountId $editorId, \DateTimeImmutable $now): self
    {
        return new self($id, $publication->id(), max(1, $number), $publication->title(), $publication->content(), $editorId, $now);
    }

    public function id(): PublicationRevisionId
    {
        return $this->id;
    }

    public function publicationId(): PublicationId
    {
        return $this->publicationId;
    }

    public function number(): int
    {
        return $this->number;
    }

    public function title(): Label
    {
        return $this->title;
    }

    public function content(): ContentBlocks
    {
        return $this->content;
    }

    public function editorId(): AccountId
    {
        return $this->editorId;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
