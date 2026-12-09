<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\List;

use App\Vocabulary\Domain\Word\UseCase\List\Service\WordListPresenter;

interface WordListUseCase
{
    public function execute(WordListRequest $request, WordListPresenter $presenter): void;
}
