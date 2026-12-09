<?php

declare(strict_types=1);

namespace App\Speech\Presentation\Json\AudioClip;

use App\Speech\Domain\AudioClip\UseCase\Upload\ClipUploadResponse;
use App\Speech\Domain\AudioClip\UseCase\Upload\Service\ClipUploadPresenter;
use App\Speech\Presentation\Mapper\AudioClipViewModelMapper;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ClipUploadJsonPresenter implements ClipUploadPresenter
{
    private ?JsonResponse $response = null;

    public function __construct(private readonly AudioClipViewModelMapper $mapper)
    {
    }

    public function present(ClipUploadResponse $response): void
    {
        $this->response = new JsonResponse($this->mapper->toArray($response->clip), JsonResponse::HTTP_CREATED);
    }

    public function response(): JsonResponse
    {
        return $this->response ?? throw new \LogicException('Aucune reponse presentee.');
    }
}
