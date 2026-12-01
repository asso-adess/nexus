<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Root;

use Symfony\Component\Routing\Attribute\Route;

/**
 * Routes handled by the firewall (config/packages/security.yaml): their body never runs.
 */
final class SecurityEntryPointsController
{
    #[Route('/api/v1/auth/login', name: 'api_login', methods: ['POST'])]
    public function apiLogin(): never
    {
        throw new \LogicException('Intercepted by the json_login authenticator.');
    }

    #[Route('/deconnexion', name: 'logout', methods: ['GET'])]
    public function logout(): never
    {
        throw new \LogicException('Intercepted by the logout listener.');
    }
}
