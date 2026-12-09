<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Register;

use App\Vocabulary\Domain\Word\UseCase\Register\Service\WordRegisterPresenter;

final readonly class WordRegisterUseCaseWithRequestValidation implements WordRegisterUseCase
{
    public function __construct(
        private WordRegisterUseCase $next,
        private WordRegisterRequestValidator $validator,
    ) {
    }

    public function execute(WordRegisterRequest $request, WordRegisterPresenter $presenter): void
    {
        $this->validator->validate($request);
        $this->next->execute($request, $presenter);
    }
}
