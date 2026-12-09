<?php

declare(strict_types=1);

namespace App\Speech\Presentation\Console;

use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingResponse;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\Service\ClipGenerateMissingPresenter;

/**
 * Garde la reponse d'un lot pour la commande console, qui decide de relancer ou non.
 */
final class ClipGenerateMissingConsolePresenter implements ClipGenerateMissingPresenter
{
    private ?ClipGenerateMissingResponse $response = null;

    public function present(ClipGenerateMissingResponse $response): void
    {
        $this->response = $response;
    }

    public function response(): ClipGenerateMissingResponse
    {
        return $this->response ?? throw new \LogicException('Aucune reponse presentee.');
    }
}
