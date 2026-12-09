<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\RegisterLegacy;

interface ClipRegisterLegacyUseCase
{
    /**
     * Idempotent : un mot qui a deja un clip legacy n'en recoit pas un second.
     */
    public function execute(ClipRegisterLegacyRequest $request): void;
}
