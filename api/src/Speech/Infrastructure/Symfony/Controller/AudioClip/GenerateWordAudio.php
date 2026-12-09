<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Symfony\Controller\AudioClip;

use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateRequest;
use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateUseCase;
use App\Speech\Presentation\Json\AudioClip\ClipGenerateJsonPresenter;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final readonly class GenerateWordAudio
{
    public function __construct(
        private ClipGenerateUseCase $useCase,
        private ClipGenerateJsonPresenter $presenter,
    ) {
    }

    #[Route('/api/words/{id}/audio/generate', name: 'api_words_audio_generate', methods: ['POST'])]
    public function __invoke(ClipGenerateRequest $request): JsonResponse
    {
        $this->useCase->execute($request, $this->presenter);

        return $this->presenter->response();
    }
}
