<?php

declare(strict_types=1);

namespace App\Infrastructure\Security\Symfony;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * Gives presentation adapters the id of the signed-in account, passed to use
 * cases as "actorId".
 */
final readonly class CurrentUser
{
    public function __construct(
        private Security $security,
    ) {}

    public function id(): string
    {
        return $this->user()->id();
    }

    /**
     * The signed-in account, or null for an anonymous visitor (public pages).
     */
    public function idOrNull(): ?string
    {
        $user = $this->security->getUser();

        return $user instanceof SecurityUser ? $user->id() : null;
    }

    public function user(): SecurityUser
    {
        $user = $this->security->getUser();
        if (!$user instanceof SecurityUser) {
            throw new AccessDeniedException('Authentication required.');
        }

        return $user;
    }
}
