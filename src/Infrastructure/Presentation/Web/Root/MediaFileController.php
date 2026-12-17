<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\Web\Root;

use App\Application\UseCase\Media\GetMediaFile\GetMediaFileRequest;
use App\Application\UseCase\Media\GetMediaFile\GetMediaFileUseCase;
use App\Infrastructure\Security\Symfony\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\EventListener\AbstractSessionListener;
use Symfony\Component\Routing\Attribute\Route;

/**
 * A file of a media library: public when an online publication shows it, otherwise only for the
 * coordinators of its structure (404 for anyone else). Never cached by shared caches unless public.
 */
final class MediaFileController extends AbstractController
{
    public function __construct(
        private readonly GetMediaFileUseCase $useCase,
        private readonly CurrentUser $currentUser,
    ) {}

    #[Route('/media/{key}', name: 'media_file', requirements: ['key' => '\d{4}/\d{2}/[0-9a-f-]{36}\.[a-z0-9]+'], methods: ['GET'])]
    public function __invoke(string $key): Response
    {
        $file = $this->useCase->execute(new GetMediaFileRequest($this->currentUser->idOrNull(), $key))->readModel;
        $response = new Response($file->contents, Response::HTTP_OK, [
            'Content-Type' => $file->mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline',
        ]);
        if ($file->public) {
            // The same bytes for everyone: the session listener must not turn it private.
            $response->headers->set(AbstractSessionListener::NO_AUTO_CACHE_CONTROL_HEADER, 'true');
            $response->setPublic();
            $response->setMaxAge(3600);
        } else {
            $response->setPrivate();
            $response->headers->addCacheControlDirective('no-store');
        }

        return $response;
    }
}
