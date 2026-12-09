<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Retrieve;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Vocabulary\Domain\Word\Service\Query\WordRetrieveQuery;
use App\Vocabulary\Domain\Word\UseCase\Retrieve\Service\WordRetrievePresenter;

final readonly class WordRetrieveInteractor implements WordRetrieveUseCase
{
    public function __construct(private WordRetrieveQuery $query)
    {
    }

    public function execute(WordRetrieveRequest $request, WordRetrievePresenter $presenter): void
    {
        $presenter->present(new WordRetrieveResponse($this->query->retrieve(WordIdentifier::fromString($request->id))));
    }
}
