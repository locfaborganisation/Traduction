<?php

declare(strict_types=1);

namespace App\Tests\Unit\Speech;

use App\Shared\Domain\Exception\ResourceNotFound;
use App\Speech\Domain\AudioClip\ValueObject\AudioContent;
use App\Speech\Domain\AudioClip\ValueObject\AudioFileName;
use App\Speech\Domain\AudioClip\ValueObject\AudioFormat;
use App\Speech\Infrastructure\Storage\LocalAudioStorage;
use PHPUnit\Framework\TestCase;

final class LocalAudioStorageTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir().'/darija-storage-'.bin2hex(random_bytes(4));
    }

    protected function tearDown(): void
    {
        foreach (glob($this->directory.'/*') ?: [] as $file) {
            unlink($file);
        }
        if (is_dir($this->directory)) {
            rmdir($this->directory);
        }
    }

    public function testStoreOpenAndRemove(): void
    {
        $storage = new LocalAudioStorage($this->directory);
        $name = AudioFileName::fromString('abc-123.mp3');

        $storage->store($name, new AudioContent('bytes', AudioFormat::Mp3));
        $opened = $storage->open($name);

        self::assertSame('bytes', file_get_contents($opened->path));
        self::assertSame(AudioFormat::Mp3, $opened->format);

        $storage->remove($name);
        $storage->remove($name);

        $this->expectException(ResourceNotFound::class);
        $storage->open($name);
    }
}
