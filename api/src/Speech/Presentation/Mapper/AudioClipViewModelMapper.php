<?php

declare(strict_types=1);

namespace App\Speech\Presentation\Mapper;

use App\Shared\Presentation\Json\AudioUrlFormatter;
use App\Speech\Domain\AudioClip\Entity\AudioClip;

final readonly class AudioClipViewModelMapper
{
    public function __construct(private AudioUrlFormatter $audioUrls)
    {
    }

    /**
     * @return array{id: string, url: string, voice: string, source: string}
     */
    public function toArray(AudioClip $clip): array
    {
        return [
            'id' => $clip->id->value,
            'url' => $this->audioUrls->format($clip->location->value),
            'voice' => $clip->voice,
            'source' => $clip->source->value,
        ];
    }
}
