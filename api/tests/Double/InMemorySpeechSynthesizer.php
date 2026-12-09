<?php

declare(strict_types=1);

namespace App\Tests\Double;

use App\Speech\Domain\AudioClip\Exception\SpeechSynthesisFailed;
use App\Speech\Domain\AudioClip\Service\SpeechSynthesizer;
use App\Speech\Domain\AudioClip\ValueObject\AudioContent;
use App\Speech\Domain\AudioClip\ValueObject\AudioFormat;
use App\Speech\Domain\Voice\ValueObject\Voice;
use App\Tests\Support\Mp3Sample;

final class InMemorySpeechSynthesizer implements SpeechSynthesizer
{
    /** @var list<array{text: string, voice: string}> */
    public array $calls = [];
    private bool $failing = false;
    /** @var list<string> */
    private array $failingTexts = [];

    public function fail(): void
    {
        $this->failing = true;
    }

    public function failFor(string $text): void
    {
        $this->failingTexts[] = $text;
    }

    public function synthesize(string $text, Voice $voice): AudioContent
    {
        $this->calls[] = ['text' => $text, 'voice' => $voice->value];

        if ($this->failing || \in_array($text, $this->failingTexts, true)) {
            throw SpeechSynthesisFailed::because('double de test configure en echec.');
        }

        return new AudioContent(Mp3Sample::bytes(), AudioFormat::Mp3);
    }
}
