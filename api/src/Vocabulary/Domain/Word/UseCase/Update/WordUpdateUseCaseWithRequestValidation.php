<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Update;

use App\Vocabulary\Domain\Word\UseCase\Update\Service\WordUpdatePresenter;

final readonly class WordUpdateUseCaseWithRequestValidation implements WordUpdateUseCase
{
    public function __construct(
        private WordUpdateUseCase $next,
        private WordUpdateRequestValidator $validator,
    ) {
    }

    public function execute(WordUpdateRequest $request, WordUpdatePresenter $presenter): void
    {
        $this->validator->validate($request);
        $this->next->execute($request, $presenter);
    }
}
