<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\CreateBlogCategory;

use App\Application\Service\Security\AccessControl;
use App\Application\UseCase\UseCaseInterface;
use App\Application\UseCase\UseCaseRequestInterface;
use App\Domain\Entity\BlogCategory;
use App\Domain\Exception\Blog\BlogCategoryAlreadyExistsException;
use App\Domain\Exception\Blog\InvalidBlogCategoryException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Exception\Structure\StructureNotFoundException;
use App\Domain\Port\Clock\ClockInterface;
use App\Domain\Port\Identity\IdGeneratorInterface;
use App\Domain\Port\Identity\IdValidatorInterface;
use App\Domain\Port\Repository\BlogCategoryRepositoryInterface;
use App\Domain\Port\Repository\StructureRepositoryInterface;
use App\Domain\ReadModel\Publication\BlogCategoryView;
use App\Domain\ValueObject\Blog\BlogCategoryId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\LocalizedLabels;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * An administrator of the structure adds a category to its blog, named in its languages.
 *
 * @implements UseCaseInterface<CreateBlogCategoryRequest, CreateBlogCategoryResponse>
 */
final readonly class CreateBlogCategoryUseCase implements UseCaseInterface
{
    public function __construct(
        private AccessControl $accessControl,
        private StructureRepositoryInterface $structures,
        private BlogCategoryRepositoryInterface $categories,
        private IdGeneratorInterface $idGenerator,
        private IdValidatorInterface $idValidator,
        private ClockInterface $clock,
    ) {}

    /**
     * @param CreateBlogCategoryRequest $request
     *
     * @throws ActionNotAllowedException
     * @throws StructureNotFoundException
     * @throws InvalidBlogCategoryException
     * @throws BlogCategoryAlreadyExistsException
     * @throws InvalidValueException
     */
    public function execute(UseCaseRequestInterface $request): CreateBlogCategoryResponse
    {
        $actor = $this->accessControl->actor($request->actorId);
        try {
            $structure = $this->structures->get(StructureId::make($request->structureId, $this->idValidator));
        } catch (InvalidValueException) {
            throw StructureNotFoundException::withId($request->structureId);
        }
        $this->accessControl->require($actor, $structure->id(), HabilitationRole::Admin);

        $names = new LocalizedLabels($request->names);
        $language = $structure->languages()->default();
        $slug = null === $request->slug || '' === trim($request->slug) ? Slug::fromText($names->in($language)) : new Slug($request->slug);
        $category = BlogCategory::create(BlogCategoryId::make($this->idGenerator->generate()), $structure, $slug, $names, $this->clock->now());
        $this->categories->save($category);

        return new CreateBlogCategoryResponse(BlogCategoryView::of($category, $language));
    }
}
