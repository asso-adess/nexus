<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * The single browser of a scenario. "test.client" is not a shared service: each
 * context injecting it directly would get its own cookies, hence its own session.
 */
final readonly class Browser
{
    public function __construct(
        #[Autowire(service: 'test.client')]
        private KernelBrowser $client,
    ) {
        $this->client->disableReboot();
        $this->client->followRedirects();
    }

    public function client(): KernelBrowser
    {
        return $this->client;
    }
}
