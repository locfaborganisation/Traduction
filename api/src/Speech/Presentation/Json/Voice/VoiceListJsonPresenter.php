<?php

declare(strict_types=1);

namespace App\Speech\Presentation\Json\Voice;

use App\Speech\Domain\Voice\UseCase\List\Service\VoiceListPresenter;
use App\Speech\Domain\Voice\UseCase\List\VoiceListResponse;
use App\Speech\Domain\Voice\ValueObject\Voice;
use Symfony\Component\HttpFoundation\JsonResponse;

final class VoiceListJsonPresenter implements VoiceListPresenter
{
    private ?JsonResponse $response = null;

    public function present(VoiceListResponse $response): void
    {
        $this->response = new JsonResponse(array_map(
            static fn (Voice $voice): array => [
                'code' => $voice->value,
                'label' => $voice->label(),
                'gender' => $voice->gender(),
            ],
            $response->voices,
        ));
    }

    public function response(): JsonResponse
    {
        return $this->response ?? throw new \LogicException('Aucune reponse presentee.');
    }
}
