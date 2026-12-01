<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise\PlanExerciseProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise\RegisterToExerciseProcessor;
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
    ],
    routePrefix: '/v1',
)]
final class ExerciseResource
{
    public const array TAGS = ['V1 - Global Crisis'];
}
