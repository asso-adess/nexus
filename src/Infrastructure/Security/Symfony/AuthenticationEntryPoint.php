<?php

declare(strict_types=1);

namespace App\Infrastructure\Security\Symfony;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface;

/**
 * An anonymous API call gets a 401; an anonymous visitor is sent to the sign-in page.
 */
final readonly class AuthenticationEntryPoint implements AuthenticationEntryPointInterface
{
    public function __construct(
        private UrlGeneratorInterface $urlGenerator,
    ) {}

    public function start(Request $request, ?AuthenticationException $authException = null): Response
    {
        if (str_starts_with($request->getPathInfo(), '/api/')) {
            return new JsonResponse(['title' => 'Unauthorized', 'detail' => 'Authentication required.', 'status' => 401], 401);
        }

        return new RedirectResponse($this->urlGenerator->generate('login', ['_locale' => $request->getLocale()]));
    }
}
