<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Presentation;

use App\Infrastructure\Presentation\Web\EventListener\ConcurrentModificationListener;
use Doctrine\ORM\OptimisticLockException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\HttpKernelInterface;

final class ConcurrentModificationListenerTest extends TestCase
{
    public function testAPageActionGoesBackToItsOriginWithAMessage(): void
    {
        $session = new Session(new MockArraySessionStorage());
        $event = $this->event(Request::create('https://adess.test/fr/structures/1/adhesions', 'POST', server: ['HTTP_REFERER' => 'https://adess.test/fr/structures/1/adhesions']), $session);

        (new ConcurrentModificationListener())($event);

        $response = $event->getResponse();
        self::assertInstanceOf(RedirectResponse::class, $response);
        self::assertSame(303, $response->getStatusCode());
        self::assertSame('https://adess.test/fr/structures/1/adhesions', $response->getTargetUrl());
        self::assertSame(['concurrency.conflict'], $session->getFlashBag()->get('error'));
    }

    public function testWithoutAnOriginOnThisSiteThePageShowsAConflict(): void
    {
        foreach ([[], ['HTTP_REFERER' => 'https://elsewhere.test/fr']] as $server) {
            $event = $this->event(Request::create('https://adess.test/fr/admin/comptes', 'POST', server: $server), new Session(new MockArraySessionStorage()));

            (new ConcurrentModificationListener())($event);

            self::assertNull($event->getResponse());
            $exception = $event->getThrowable();
            self::assertInstanceOf(HttpException::class, $exception);
            self::assertSame(409, $exception->getStatusCode());
        }
    }

    public function testAPageDoesNotReloadItselfAfterAConflict(): void
    {
        $event = $this->event(Request::create('https://adess.test/fr/mon-espace', 'GET', server: ['HTTP_REFERER' => 'https://adess.test/fr/mon-espace']), new Session(new MockArraySessionStorage()));

        (new ConcurrentModificationListener())($event);

        self::assertNull($event->getResponse());
        self::assertInstanceOf(HttpException::class, $event->getThrowable());
    }

    public function testTheApiAndOtherErrorsAreLeftAlone(): void
    {
        $api = $this->event(Request::create('https://adess.test/api/v1/accounts/1/review', 'POST', server: ['HTTP_REFERER' => 'https://adess.test/fr']), new Session(new MockArraySessionStorage()));
        (new ConcurrentModificationListener())($api);
        self::assertInstanceOf(OptimisticLockException::class, $api->getThrowable(), 'api_platform.yaml answers 409.');
        self::assertNull($api->getResponse());

        $other = new \RuntimeException('Something else');
        $request = Request::create('https://adess.test/fr', 'POST', server: ['HTTP_REFERER' => 'https://adess.test/fr']);
        $event = new ExceptionEvent($this->createStub(HttpKernelInterface::class), $request, HttpKernelInterface::MAIN_REQUEST, $other);
        (new ConcurrentModificationListener())($event);
        self::assertSame($other, $event->getThrowable());
        self::assertNull($event->getResponse());
    }

    private function event(Request $request, Session $session): ExceptionEvent
    {
        $request->setSession($session);

        return new ExceptionEvent($this->createStub(HttpKernelInterface::class), $request, HttpKernelInterface::MAIN_REQUEST, OptimisticLockException::lockFailed(new \stdClass()));
    }
}
