<?php

declare(strict_types=1);

namespace App\Application\UseCase\Study\WriteStudyAnalysis;

use App\Application\Service\Security\AccessControl;
use App\Application\Service\Study\StudyAccess;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Study\InvalidStudyException;
use App\Domain\Exception\Study\NotInvolvedInStudyException;
use App\Domain\Exception\Study\StudyNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Repository\StudyRepositoryInterface;
use App\Domain\ValueObject\Shared\Text;

/**
 * The lead or a contributor writes the analysis of a draft study.
 *
 * @implements UseCaseInterface<WriteStudyAnalysisRequest, WriteStudyAnalysisResponse>
 */
final readonly class WriteStudyAnalysisUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StudyAccess $studyAccess,
        private StudyRepositoryInterface $studies,
        private ClockInterface $clock,
    ) {}

    /**
     * @param WriteStudyAnalysisRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StudyNotFoundException
     * @throws NotInvolvedInStudyException
     * @throws InvalidStudyException
     * @throws InvalidValueException
     * @throws AccountNotFoundException
     */
    public function execute(UseCaseRequestInterface $request): WriteStudyAnalysisResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        $study = $this->studyAccess->load($actor, $request->studyId);
        if (!$this->studyAccess->isWriter($actor, $study)) {
            throw NotInvolvedInStudyException::create();
        }
        $study->writeAnalysis(new Text($request->analysis, 20000), $this->clock->now());
        $this->studies->save($study);

        return new WriteStudyAnalysisResponse($this->studyAccess->present($actor, $study));
    }
}
