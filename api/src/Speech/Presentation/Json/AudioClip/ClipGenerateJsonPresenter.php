<?php

declare(strict_types=1);

namespace App\Speech\Presentation\Json\AudioClip;

use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateResponse;
use App\Speech\Domain\AudioClip\UseCase\Generate\Service\ClipGeneratePresenter;
use App\Speech\Presentation\Mapper\AudioClipViewModelMapper;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ClipGenerateJsonPresenter implements ClipGeneratePresenter
{
    private ?JsonResponse $response = null;

    public function __construct(private readonly AudioClipViewModelMapper $mapper)
    {
    }

    public function present(ClipGenerateResponse $response): void
    {
        $this->response = new JsonResponse($this->mapper->toArray($response->clip), JsonResponse::HTTP_CREATED);
    }

    public function response(): JsonResponse
    {
        return $this->response ?? throw new \LogicException('Aucune reponse presentee.');
    }
}
