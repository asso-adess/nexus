<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge;

use Symfony\Component\Validator\Constraints as Assert;

final class ClassifyArticleInput
{
    /** @var list<string> */
    #[Assert\Count(max: 10)]
    #[Assert\All([new Assert\Type('string')])]
    public array $themes = [];
}
