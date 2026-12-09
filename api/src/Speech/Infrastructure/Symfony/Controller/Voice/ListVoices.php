<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Symfony\Controller\Voice;

use App\Speech\Domain\Voice\UseCase\List\VoiceListRequest;
use App\Speech\Domain\Voice\UseCase\List\VoiceListUseCase;
use App\Speech\Presentation\Json\Voice\VoiceListJsonPresenter;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final readonly class ListVoices
{
    public function __construct(
        private VoiceListUseCase $useCase,
        private VoiceListJsonPresenter $presenter,
    ) {
    }

    #[Route('/api/voices', name: 'api_voices_list', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        $this->useCase->execute(new VoiceListRequest(), $this->presenter);

        return $this->presenter->response();
    }
}
