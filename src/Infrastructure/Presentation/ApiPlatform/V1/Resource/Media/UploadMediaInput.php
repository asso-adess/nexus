<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Media;

use Symfony\Component\Validator\Constraints as Assert;

final class UploadMediaInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 200)]
    public string $fileName = '';

    /**
     * The file, encoded in base64 (at most 5 MB once decoded).
     */
    #[Assert\NotBlank]
    #[Assert\Length(max: 7_000_000)]
    public string $contentBase64 = '';

    /**
     * Alternative text, read to people who cannot see the image.
     */
    #[Assert\NotBlank]
    #[Assert\Length(max: 200)]
    public string $alt = '';
}
