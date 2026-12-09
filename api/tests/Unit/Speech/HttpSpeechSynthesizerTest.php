<?php

declare(strict_types=1);

namespace App\Tests\Unit\Speech;

use App\Speech\Domain\AudioClip\Exception\SpeechSynthesisFailed;
use App\Speech\Domain\AudioClip\ValueObject\AudioFormat;
use App\Speech\Domain\Voice\ValueObject\Voice;
use App\Speech\Infrastructure\Http\HttpSpeechSynthesizer;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\Exception\TransportException;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class HttpSpeechSynthesizerTest extends TestCase
{
    public function testPostsTextAndVoiceToTheSidecarAndReturnsMp3(): void
    {
        $requests = [];
        $client = new MockHttpClient(static function (string $method, string $url, array $options) use (&$requests): MockResponse {
            $requests[] = [$method, $url, $options['body'] ?? ''];

            return new MockResponse('MP3-BYTES', ['response_headers' => ['content-type' => 'audio/mpeg']]);
        });

        $content = (new HttpSpeechSynthesizer($client, 'http://tts:8000/'))->synthesize('شكرا', Voice::Jamal);

        self::assertSame('MP3-BYTES', $content->bytes);
        self::assertSame(AudioFormat::Mp3, $content->format);
        self::assertSame('POST', $requests[0][0]);
        self::assertSame('http://tts:8000/synthesize', $requests[0][1]);
        self::assertSame(['text' => 'شكرا', 'voice' => 'ar-MA-JamalNeural'], json_decode($requests[0][2], true));
    }

    public function testSidecarErrorBecomesSynthesisFailure(): void
    {
        $client = new MockHttpClient(new MockResponse('{"detail":"Synthese indisponible"}', ['http_code' => 502]));

        $this->expectException(SpeechSynthesisFailed::class);

        (new HttpSpeechSynthesizer($client, 'http://tts:8000'))->synthesize('x', Voice::Mouna);
    }

    public function testUnreachableSidecarBecomesSynthesisFailure(): void
    {
        $client = new MockHttpClient(static fn (): MockResponse => throw new TransportException('connection refused'));

        $this->expectException(SpeechSynthesisFailed::class);

        (new HttpSpeechSynthesizer($client, 'http://tts:8000'))->synthesize('x', Voice::Mouna);
    }

    public function testEmptyAudioIsAFailure(): void
    {
        $client = new MockHttpClient(new MockResponse(''));

        $this->expectException(SpeechSynthesisFailed::class);

        (new HttpSpeechSynthesizer($client, 'http://tts:8000'))->synthesize('x', Voice::Mouna);
    }
}
