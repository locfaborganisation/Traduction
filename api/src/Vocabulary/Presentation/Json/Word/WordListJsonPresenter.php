<?php

declare(strict_types=1);

namespace App\Vocabulary\Presentation\Json\Word;

use App\Vocabulary\Domain\Word\UseCase\List\Service\WordListPresenter;
use App\Vocabulary\Domain\Word\UseCase\List\WordListResponse;
use App\Vocabulary\Presentation\Mapper\WordViewModelMapper;
use Symfony\Component\HttpFoundation\JsonResponse;

final class WordListJsonPresenter implements WordListPresenter
{
    private ?JsonResponse $response = null;

    public function __construct(private readonly WordViewModelMapper $mapper)
    {
    }

    public function present(WordListResponse $response): void
    {
        $words = $response->words;

        $this->response = new JsonResponse([
            'items' => array_map($this->mapper->toArray(...), $words->items),
            'total' => $words->total,
            'page' => $words->page,
            'perPage' => $words->perPage,
        ]);
    }

    public function response(): JsonResponse
    {
        return $this->response ?? throw new \LogicException('Aucune reponse presentee.');
    }
}
