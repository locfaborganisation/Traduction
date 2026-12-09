<?php

declare(strict_types=1);

namespace App\Tests\Unit\Speech;

use App\Shared\Domain\Exception\ResourceNotFound;
use App\Speech\Domain\AudioClip\ValueObject\AudioFileName;
use App\Speech\Domain\AudioClip\ValueObject\AudioFormat;
use App\Speech\Domain\AudioClip\ValueObject\AudioLocation;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AudioValueObjectsTest extends TestCase
{
    /**
     * @return iterable<string, array{string, AudioFormat|null}>
     */
    public static function mimeTypes(): iterable
    {
        yield 'mp3' => ['audio/mpeg', AudioFormat::Mp3];
        yield 'webm audio' => ['audio/webm;codecs=opus', AudioFormat::Webm];
        yield 'webm detecte comme video' => ['video/webm', AudioFormat::Webm];
        yield 'ogg' => ['audio/ogg', AudioFormat::Ogg];
        yield 'wav' => ['audio/x-wav', AudioFormat::Wav];
        yield 'pdf refuse' => ['application/pdf', null];
    }

    #[DataProvider('mimeTypes')]
    public function testMimeTypeMapping(string $mime, ?AudioFormat $expected): void
    {
        self::assertSame($expected, AudioFormat::tryFromMimeType($mime));
    }

    #[DataProvider('unsafeNames')]
    public function testFileNameRefusesPaths(string $name): void
    {
        $this->expectException(ResourceNotFound::class);

        AudioFileName::fromString($name);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function unsafeNames(): iterable
    {
        yield 'traversal' => ['../secret.mp3'];
        yield 'sous-dossier' => ['a/b.mp3'];
        yield 'extension inconnue' => ['a.php'];
        yield 'sans extension' => ['abc'];
    }

    public function testLocationDistinguishesRemoteFromStored(): void
    {
        self::assertTrue(AudioLocation::fromString('https://example.org/a.mp3')->isRemote());
        self::assertFalse(AudioLocation::fromString('abc.mp3')->isRemote());
        self::assertSame(AudioFormat::Mp3, AudioLocation::fromString('abc.mp3')->fileName()->format());
    }

    public function testRemoteLocationRejectsOtherSchemes(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        AudioLocation::remote('file:///etc/passwd');
    }
}
