<?php

declare(strict_types=1);

namespace App\Speech\Domain\Voice\UseCase\List;

use App\Speech\Domain\Voice\ValueObject\Voice;

final readonly class VoiceListResponse
{
    /**
     * @param list<Voice> $voices
     */
    public function __construct(public array $voices)
    {
    }
}
