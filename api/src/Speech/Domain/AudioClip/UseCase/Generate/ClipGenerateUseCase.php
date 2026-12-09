<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Generate;

use App\Speech\Domain\AudioClip\UseCase\Generate\Service\ClipGeneratePresenter;

interface ClipGenerateUseCase
{
    /**
     * @throws \App\Shared\Domain\Exception\ResourceNotFound
     * @throws \App\Speech\Domain\AudioClip\Exception\SpeechSynthesisFailed
     */
    public function execute(ClipGenerateRequest $request, ClipGeneratePresenter $presenter): void;
}
