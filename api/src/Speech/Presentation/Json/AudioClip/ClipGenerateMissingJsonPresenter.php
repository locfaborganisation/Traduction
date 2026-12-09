<?php

declare(strict_types=1);

namespace App\Speech\Presentation\Json\AudioClip;

use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingResponse;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\Service\ClipGenerateMissingPresenter;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ClipGenerateMissingJsonPresenter implements ClipGenerateMissingPresenter
{
    private ?JsonResponse $response = null;

    public function present(ClipGenerateMissingResponse $response): void
    {
        $this->response = new JsonResponse([
            'generated' => $response->generated,
            'failed' => $response->failed,
            'remaining' => $response->remaining,
        ]);
    }

    public function response(): JsonResponse
    {
        return $this->response ?? throw new \LogicException('Aucune reponse presentee.');
    }
}
