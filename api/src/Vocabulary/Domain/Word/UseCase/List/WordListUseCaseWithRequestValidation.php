<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\List;

use App\Vocabulary\Domain\Word\UseCase\List\Service\WordListPresenter;

final readonly class WordListUseCaseWithRequestValidation implements WordListUseCase
{
    public function __construct(
        private WordListUseCase $next,
        private WordListRequestValidator $validator,
    ) {
    }

    public function execute(WordListRequest $request, WordListPresenter $presenter): void
    {
        $this->validator->validate($request);
        $this->next->execute($request, $presenter);
    }
}
