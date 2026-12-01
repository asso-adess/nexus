<?php

declare(strict_types=1);

namespace App\Application\Service\Contribution;

use App\Domain\Entity\Contribution;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\Mission\MissionNotFoundException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\MissionRepositoryInterface;
use App\Domain\ReadModel\Contribution\ContributionDetails;

/**
 * Builds the read model of a contribution with its mission title and member name.
 */
final readonly class ContributionPresenter
{
    public function __construct(
        private MissionRepositoryInterface $missions,
        private AccountRepositoryInterface $accounts,
    ) {}

    /**
     * @throws MissionNotFoundException
     * @throws AccountNotFoundException
     */
    public function present(Contribution $contribution): ContributionDetails
    {
        return ContributionDetails::of($contribution, $this->missions->get($contribution->missionId()), $this->accounts->get($contribution->accountId()));
    }
}
