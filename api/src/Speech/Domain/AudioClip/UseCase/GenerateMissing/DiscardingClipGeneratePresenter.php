<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\GenerateMissing;

use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateResponse;
use App\Speech\Domain\AudioClip\UseCase\Generate\Service\ClipGeneratePresenter;

/**
 * Le lot ne s'interesse qu'au compte des clips : chaque reponse unitaire est ecartee.
 */
final readonly class DiscardingClipGeneratePresenter implements ClipGeneratePresenter
{
    public function present(ClipGenerateResponse $response): void
    {
    }
}
