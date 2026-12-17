<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Form\Media;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Constraints as Assert;

final class MediaUploadData
{
    #[Assert\NotNull]
    #[Assert\Image(maxSize: '5M', mimeTypes: ['image/jpeg', 'image/png', 'image/webp', 'image/gif'])]
    public ?UploadedFile $file = null;

    #[Assert\NotBlank]
    #[Assert\Length(max: 200)]
    public string $alt = '';
}
