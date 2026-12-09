<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Symfony\Controller\AudioClip;

use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingRequest;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingUseCase;
use App\Speech\Presentation\Json\AudioClip\ClipGenerateMissingJsonPresenter;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final readonly class GenerateMissingAudio
{
    public function __construct(
        private ClipGenerateMissingUseCase $useCase,
        private ClipGenerateMissingJsonPresenter $presenter,
    ) {
    }

    #[Route('/api/audio/generate-missing', name: 'api_audio_generate_missing', methods: ['POST'])]
    public function __invoke(ClipGenerateMissingRequest $request): JsonResponse
    {
        $this->useCase->execute($request, $this->presenter);

        return $this->presenter->response();
    }
}
