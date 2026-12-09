<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\Controller\Word;

use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterRequest;
use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterUseCase;
use App\Vocabulary\Presentation\Json\Word\WordRegisterJsonPresenter;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final readonly class RegisterWord
{
    public function __construct(
        private WordRegisterUseCase $useCase,
        private WordRegisterJsonPresenter $presenter,
    ) {
    }

    #[Route('/api/words', name: 'api_words_register', methods: ['POST'])]
    public function __invoke(WordRegisterRequest $request): JsonResponse
    {
        $this->useCase->execute($request, $this->presenter);

        return $this->presenter->response();
    }
}
