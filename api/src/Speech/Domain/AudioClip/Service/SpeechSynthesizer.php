<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\Service;

use App\Speech\Domain\AudioClip\Exception\SpeechSynthesisFailed;
use App\Speech\Domain\AudioClip\ValueObject\AudioContent;
use App\Speech\Domain\Voice\ValueObject\Voice;

interface SpeechSynthesizer
{
    /**
     * @throws SpeechSynthesisFailed
     */
    public function synthesize(string $text, Voice $voice): AudioContent;
}
