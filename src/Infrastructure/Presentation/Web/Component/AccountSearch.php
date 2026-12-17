<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Component;

use App\Application\UseCase\Account\ListAccounts\ListAccountsRequest;
use App\Application\UseCase\Account\ListAccounts\ListAccountsUseCase;
use App\Domain\ReadModel\Account\AccountDetails;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

/**
 * Back office: accounts filtered live by name or email and by status (ADR 0019).
 */
#[AsLiveComponent]
final class AccountSearch
{
    use DefaultActionTrait;

    #[LiveProp(writable: true, url: true)]
    public string $query = '';

    #[LiveProp(writable: true, url: true)]
    public string $status = '';

    public function __construct(
        private readonly ListAccountsUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    /**
     * @return list<AccountDetails>
     */
    public function getAccounts(): array
    {
        return $this->useCase->execute(new ListAccountsRequest($this->currentUser->id(), '' === $this->status ? null : $this->status, $this->query))->readModel;
    }
}
