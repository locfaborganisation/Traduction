<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Symfony\Controller\AudioClip;

use App\Speech\Domain\AudioClip\UseCase\RetrieveFile\AudioFileRetrieveRequest;
use App\Speech\Domain\AudioClip\UseCase\RetrieveFile\AudioFileRetrieveUseCase;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Routing\Attribute\Route;

final readonly class ServeAudio
{
    public function __construct(private AudioFileRetrieveUseCase $useCase)
    {
    }

    #[Route('/audio/{file}', name: 'audio_serve', requirements: ['file' => '[^/]+'], methods: ['GET'])]
    public function __invoke(AudioFileRetrieveRequest $request): BinaryFileResponse
    {
        $audio = $this->useCase->execute($request);

        $response = new BinaryFileResponse($audio->path);
        $response->headers->set('Content-Type', $audio->format->mimeType());
        $response->setPublic();
        $response->setMaxAge(3600);

        return $response;
    }
}
