<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Http;

use App\Speech\Domain\AudioClip\Exception\SpeechSynthesisFailed;
use App\Speech\Domain\AudioClip\Service\SpeechSynthesizer;
use App\Speech\Domain\AudioClip\ValueObject\AudioContent;
use App\Speech\Domain\AudioClip\ValueObject\AudioFormat;
use App\Speech\Domain\Voice\ValueObject\Voice;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Adapteur vers le sidecar `tts` (POST /synthesize -> audio/mpeg).
 */
final readonly class HttpSpeechSynthesizer implements SpeechSynthesizer
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $ttsBaseUrl,
    ) {
    }

    public function synthesize(string $text, Voice $voice): AudioContent
    {
        try {
            $response = $this->httpClient->request('POST', rtrim($this->ttsBaseUrl, '/').'/synthesize', [
                'json' => ['text' => $text, 'voice' => $voice->value],
                'timeout' => 30,
            ]);

            $status = $response->getStatusCode();
            if (200 !== $status) {
                throw SpeechSynthesisFailed::because(\sprintf('le service vocal a repondu %d.', $status));
            }

            $bytes = $response->getContent();
        } catch (ExceptionInterface) {
            throw SpeechSynthesisFailed::because('service vocal injoignable ou en erreur.');
        }

        if ('' === $bytes) {
            throw SpeechSynthesisFailed::because('audio vide.');
        }

        return new AudioContent($bytes, AudioFormat::Mp3);
    }
}
