<?php

declare(strict_types=1);

namespace App\Infrastructure\Security\Symfony;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;

/**
 * POST /api/v1/auth/login answers with the signed-in account; the session cookie carries the authentication.
 * When "secondFactorRequired" is true, nothing else is reachable until POST /api/v1/auth/second-factor.
 */
final class JsonLoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    public function onAuthenticationSuccess(Request $request, TokenInterface $token): JsonResponse
    {
        $user = $token->getUser();
        \assert($user instanceof SecurityUser);

        return new JsonResponse(['id' => $user->id(), 'email' => $user->getUserIdentifier(), 'displayName' => $user->displayName(), 'roles' => $user->getRoles(), 'secondFactorRequired' => $user->hasSecondFactor()]);
    }
}
