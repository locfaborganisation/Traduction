<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Symfony\Controller\AudioClip;

use App\Speech\Domain\AudioClip\UseCase\Upload\ClipUploadRequest;
use App\Speech\Domain\AudioClip\UseCase\Upload\ClipUploadUseCase;
use App\Speech\Presentation\Json\AudioClip\ClipUploadJsonPresenter;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final readonly class UploadWordAudio
{
    public function __construct(
        private ClipUploadUseCase $useCase,
        private ClipUploadJsonPresenter $presenter,
    ) {
    }

    #[Route('/api/words/{id}/audio', name: 'api_words_audio_upload', methods: ['POST'])]
    public function __invoke(ClipUploadRequest $request): JsonResponse
    {
        $this->useCase->execute($request, $this->presenter);

        return $this->presenter->response();
    }
}
