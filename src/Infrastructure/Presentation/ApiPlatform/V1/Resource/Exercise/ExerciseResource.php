<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge\KnowledgeArticleOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise\CapitaliseLessonProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise\ConductExerciseProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise\PlanExerciseProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise\RecordLessonProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise\RegisterToExerciseProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise\ReleaseInjectProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise\ScheduleInjectProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Exercise\GetExerciseProvider;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Exercise\ListExercisesProvider;

#[ApiResource(
    shortName: 'Exercise',
    operations: [
        new Post(
            uriTemplate: '/structures/{structureId}/exercises',
            openapi: new Operation(tags: self::TAGS, summary: 'Plan a simulation exercise in a structure (coordinators)'),
            security: "is_granted('ROLE_USER')",
            input: PlanExerciseInput::class,
            output: ExerciseOutput::class,
            read: false,
            processor: PlanExerciseProcessor::class,
        ),
        new GetCollection(
            uriTemplate: '/structures/{structureId}/exercises',
            openapi: new Operation(tags: self::TAGS, summary: 'Exercises of a structure (its members)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: ExerciseSummaryOutput::class,
            provider: ListExercisesProvider::class,
        ),
        new Get(
            uriTemplate: '/exercises/{id}',
            openapi: new Operation(tags: self::TAGS, summary: 'An exercise and its participants (members of its structure)'),
            security: "is_granted('ROLE_USER')",
            output: ExerciseOutput::class,
            provider: GetExerciseProvider::class,
        ),
        new Post(
            uriTemplate: '/exercises/{id}/registrations',
            openapi: new Operation(tags: self::TAGS, summary: 'Register to an exercise (members of its structure)'),
            security: "is_granted('ROLE_USER')",
            input: false,
            output: ExerciseOutput::class,
            read: false,
            deserialize: false,
            processor: RegisterToExerciseProcessor::class,
        ),
        new Post(
            uriTemplate: '/exercises/{id}/conduct',
            openapi: new Operation(tags: self::TAGS, summary: 'Start or finish an exercise (coordinators)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: ConductExerciseInput::class,
            output: ExerciseOutput::class,
            read: false,
            processor: ConductExerciseProcessor::class,
        ),
        new Post(
            uriTemplate: '/exercises/{id}/injects',
            openapi: new Operation(tags: self::TAGS, summary: 'Schedule an inject at T+N minutes (coordinators)'),
            security: "is_granted('ROLE_USER')",
            input: ScheduleInjectInput::class,
            output: ExerciseOutput::class,
            read: false,
            processor: ScheduleInjectProcessor::class,
        ),
        new Post(
            uriTemplate: '/injects/{id}/release',
            openapi: new Operation(tags: self::TAGS, summary: 'Release an inject to the players while the exercise runs (coordinators)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: false,
            output: ExerciseOutput::class,
            read: false,
            deserialize: false,
            processor: ReleaseInjectProcessor::class,
        ),
        new Post(
            uriTemplate: '/exercises/{id}/lessons',
            openapi: new Operation(tags: self::TAGS, summary: 'Record a lesson of the after-action review of a finished exercise (coordinators)'),
            security: "is_granted('ROLE_USER')",
            input: RecordLessonInput::class,
            output: ExerciseOutput::class,
            read: false,
            processor: RecordLessonProcessor::class,
        ),
        new Post(
            uriTemplate: '/lessons/{id}/capitalisation',
            openapi: new Operation(tags: self::TAGS, summary: 'Capitalise a lesson into a draft knowledge article (coordinators)'),
            security: "is_granted('ROLE_USER')",
            input: CapitaliseLessonInput::class,
            output: KnowledgeArticleOutput::class,
            read: false,
            processor: CapitaliseLessonProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class ExerciseResource
{
    public const array TAGS = ['V1 - Global Crisis'];
}
