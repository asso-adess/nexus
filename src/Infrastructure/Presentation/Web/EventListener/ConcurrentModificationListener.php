<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\EventListener;

use Doctrine\ORM\OptimisticLockException;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\FlashBagAwareSessionInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * A write refused because someone else changed the same record in the meantime (optimistic
 * locking, ADR 0024). Nothing of the action was saved: the transaction was rolled back.
 *
 * The API answers 409 (api_platform.yaml). A page sends the person back where the action came
 * from, with a message asking them to check the record and start again; without a usable
 * origin, it shows a 409 error page.
 */
#[AsEventListener(event: KernelEvents::EXCEPTION, priority: 10)]
final class ConcurrentModificationListener
{
    public function __invoke(ExceptionEvent $event): void
    {
        $request = $event->getRequest();
        if (!$event->getThrowable() instanceof OptimisticLockException || str_starts_with($request->getPathInfo(), '/api/')) {
            return;
        }

        $origin = $this->origin($request);
        $session = $request->hasSession() ? $request->getSession() : null;
        if (null === $origin || !$session instanceof FlashBagAwareSessionInterface) {
            $event->setThrowable(new HttpException(Response::HTTP_CONFLICT, 'The record was changed by someone else during this action; nothing was saved.', $event->getThrowable()));

            return;
        }

        $session->getFlashBag()->add('error', 'concurrency.conflict');
        $event->setResponse(new RedirectResponse($origin, Response::HTTP_SEE_OTHER));
    }

    /**
     * The page the action came from, when it belongs to this site and is not the failed request
     * itself (a page reloading itself after a conflict would loop).
     */
    private function origin(Request $request): ?string
    {
        $referer = $request->headers->get('referer');
        if (null === $referer || !str_starts_with($referer, $request->getSchemeAndHttpHost().'/')) {
            return null;
        }
        if ($request->isMethodSafe() && $referer === $request->getUri()) {
            return null;
        }

        return $referer;
    }
}
