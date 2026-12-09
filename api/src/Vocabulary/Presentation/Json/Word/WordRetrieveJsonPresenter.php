<?php

declare(strict_types=1);

namespace App\Vocabulary\Presentation\Json\Word;

use App\Vocabulary\Domain\Word\UseCase\Retrieve\Service\WordRetrievePresenter;
use App\Vocabulary\Domain\Word\UseCase\Retrieve\WordRetrieveResponse;
use App\Vocabulary\Presentation\Mapper\WordViewModelMapper;
use Symfony\Component\HttpFoundation\JsonResponse;

final class WordRetrieveJsonPresenter implements WordRetrievePresenter
{
    private ?JsonResponse $response = null;

    public function __construct(private readonly WordViewModelMapper $mapper)
    {
    }

    public function present(WordRetrieveResponse $response): void
    {
        $this->response = new JsonResponse($this->mapper->toArray($response->word), 200);
    }

    public function response(): JsonResponse
    {
        return $this->response ?? throw new \LogicException('Aucune reponse presentee.');
    }
}
