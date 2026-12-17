<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Structure;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateStructureInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 20)]
    public string $code = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 200)]
    public string $name = '';

    #[Assert\Choice(choices: ['international', 'national'])]
    public string $type = 'national';

    /** @var list<string> */
    #[Assert\Count(min: 1)]
    #[Assert\All(constraints: [new Assert\Language()])]
    public array $languages = [];

    #[Assert\Country]
    public ?string $country = null;

    #[Assert\Uuid]
    public ?string $parentId = null;
}
