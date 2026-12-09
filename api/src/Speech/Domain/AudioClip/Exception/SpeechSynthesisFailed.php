<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\Exception;

use App\Shared\Domain\Exception\ExternalServiceFailed;

final class SpeechSynthesisFailed extends ExternalServiceFailed
{
    public static function because(string $reason): self
    {
        return new self(\sprintf('La synthese vocale a echoue : %s', $reason));
    }
}
