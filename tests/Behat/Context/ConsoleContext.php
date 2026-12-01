<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use Behat\Behat\Context\Context;
use Behat\Step\Then;
use Behat\Step\When;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\ApplicationTester;

/**
 * Runs console commands (the scheduled jobs) in the kernel shared with the browser.
 */
final class ConsoleContext implements Context
{
    private ?ApplicationTester $tester = null;

    public function __construct(
        private readonly Browser $browser,
    ) {}

    #[When('j\'exécute la commande :command')]
    public function run(string $command): void
    {
        $application = new Application($this->browser->client()->getKernel());
        $application->setAutoExit(false);
        $this->tester = new ApplicationTester($application);
        $this->tester->run(['command' => $command, '--no-interaction' => true]);
    }

    #[Then('la commande réussit en affichant :text')]
    public function assertSuccess(string $text): void
    {
        $tester = $this->tester ?? throw new \RuntimeException('No command was run.');
        $output = preg_replace('/\s+/', ' ', $tester->getDisplay()) ?? '';
        Expect::true(0 === $tester->getStatusCode(), \sprintf('The command failed: %s', $output));
        Expect::true(str_contains($output, $text), \sprintf('"%s" not found in the output: %s', $text, $output));
    }
}
