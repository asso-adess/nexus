<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Publication;

enum BlockType: string
{
    case Paragraph = 'paragraph';
    case Heading = 'heading';
    case Image = 'image';
    case Quote = 'quote';
    case Video = 'video';
}
