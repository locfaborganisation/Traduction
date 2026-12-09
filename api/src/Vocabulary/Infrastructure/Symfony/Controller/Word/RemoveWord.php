<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\Controller\Word;

use App\Vocabulary\Domain\Word\UseCase\Remove\WordRemoveRequest;
use App\Vocabulary\Domain\Word\UseCase\Remove\WordRemoveUseCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final readonly class RemoveWord
{
    public function __construct(private WordRemoveUseCase $useCase)
    {
    }

    #[Route('/api/words/{id}', name: 'api_words_remove', methods: ['DELETE'])]
    public function __invoke(WordRemoveRequest $request): Response
    {
        $this->useCase->execute($request);

        return new Response(null, Response::HTTP_NO_CONTENT);
    }
}
