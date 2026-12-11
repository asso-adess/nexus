<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Component;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/**
 * Flash-style message box: <twig:Alert type="success">...</twig:Alert>.
 */
#[AsTwigComponent]
final class Alert
{
    public string $type = 'info';
}
