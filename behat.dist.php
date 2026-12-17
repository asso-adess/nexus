<?php

declare(strict_types=1);

use App\Kernel;
use App\Tests\Behat\Context\ActivationContext;
use App\Tests\Behat\Context\AiContext;
use App\Tests\Behat\Context\ApiContext;
use App\Tests\Behat\Context\AuthContext;
use App\Tests\Behat\Context\ConcurrencyContext;
use App\Tests\Behat\Context\ConsoleContext;
use App\Tests\Behat\Context\DatabaseContext;
use App\Tests\Behat\Context\OrganisationContext;
use App\Tests\Behat\Context\WebContext;
use Behat\Config\Config;
use Behat\Config\Extension;
use Behat\Config\Profile;
use Behat\Config\Suite;
use FriendsOfBehat\SymfonyExtension\ServiceContainer\SymfonyExtension;

// Acceptance scenarios (business flows, in French) run against the Symfony kernel,
// without an HTTP server: contexts are services of the test container (ADR 0018).
return (new Config())
    ->withProfile(
        (new Profile('default'))
            ->withExtension(new Extension(SymfonyExtension::class, [
                'bootstrap' => 'tests/bootstrap.php',
                'kernel' => [
                    'class' => Kernel::class,
                    'environment' => 'test',
                    'debug' => false,
                ],
            ]))
            ->withSuite(
                (new Suite('default'))
                    ->withPaths('features')
                    ->withContexts(DatabaseContext::class, ApiContext::class, WebContext::class, AuthContext::class, OrganisationContext::class, ConsoleContext::class, AiContext::class, ActivationContext::class, ConcurrencyContext::class),
            ),
    );
