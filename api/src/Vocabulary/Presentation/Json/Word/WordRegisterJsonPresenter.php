<?php

declare(strict_types=1);

namespace App\Vocabulary\Presentation\Json\Word;

use App\Vocabulary\Domain\Word\UseCase\Register\Service\WordRegisterPresenter;
use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterResponse;
use App\Vocabulary\Presentation\Mapper\WordViewModelMapper;
use Symfony\Component\HttpFoundation\JsonResponse;

final class WordRegisterJsonPresenter implements WordRegisterPresenter
{
    private ?JsonResponse $response = null;

    public function __construct(private readonly WordViewModelMapper $mapper)
    {
    }

    public function present(WordRegisterResponse $response): void
    {
        $this->response = new JsonResponse($this->mapper->toArray($response->word), 201);
    }

    public function response(): JsonResponse
    {
        return $this->response ?? throw new \LogicException('Aucune reponse presentee.');
    }
}
