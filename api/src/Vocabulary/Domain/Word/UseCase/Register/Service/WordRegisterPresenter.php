<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\UseCase\Register\Service;

use App\Vocabulary\Domain\Word\UseCase\Register\WordRegisterResponse;

interface WordRegisterPresenter
{
    public function present(WordRegisterResponse $response): void;
}
