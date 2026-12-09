<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\List;

use App\Vocabulary\Domain\Word\Filter\WordFilter;
use App\Vocabulary\Domain\Word\Service\Query\WordListQuery;
use App\Vocabulary\Domain\Word\UseCase\List\Service\WordListPresenter;
use App\Vocabulary\Domain\Word\ValueObject\AudioPresence;

final readonly class WordListInteractor implements WordListUseCase
{
    public function __construct(private WordListQuery $query)
    {
    }

    public function execute(WordListRequest $request, WordListPresenter $presenter): void
    {
        $filter = new WordFilter(
            $request->query,
            $request->category,
            AudioPresence::from($request->hasAudio),
            (int) $request->page,
            (int) $request->perPage,
        );

        $presenter->present(new WordListResponse($this->query->list($filter)));
    }
}
