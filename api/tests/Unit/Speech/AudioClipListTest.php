<?php

declare(strict_types=1);

namespace App\Tests\Unit\Speech;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\Entity\AudioClip;
use App\Speech\Domain\AudioClip\Entity\AudioClipList;
use App\Speech\Domain\AudioClip\ValueObject\AudioClipIdentifier;
use App\Speech\Domain\AudioClip\ValueObject\AudioLocation;
use App\Speech\Domain\AudioClip\ValueObject\AudioSource;
use PHPUnit\Framework\TestCase;

final class AudioClipListTest extends TestCase
{
    public function testRecordedBeatsGeneratedBeatsLegacy(): void
    {
        $list = new AudioClipList([
            $this->clip('legacy', AudioSource::Legacy, '2026-03-01'),
            $this->clip('generated', AudioSource::Generated, '2026-01-01'),
            $this->clip('recorded', AudioSource::Recorded, '2025-01-01'),
        ]);

        self::assertSame('recorded', $list->preferred()->id->value);
    }

    public function testGeneratedBeatsLegacyEvenWhenOlder(): void
    {
        $list = new AudioClipList([
            $this->clip('legacy', AudioSource::Legacy, '2026-03-01'),
            $this->clip('generated', AudioSource::Generated, '2026-01-01'),
        ]);

        self::assertSame('generated', $list->preferred()->id->value);
    }

    public function testMostRecentWinsWithinTheSameSource(): void
    {
        $list = new AudioClipList([
            $this->clip('old', AudioSource::Recorded, '2026-01-01'),
            $this->clip('new', AudioSource::Recorded, '2026-02-01'),
        ]);

        self::assertSame('new', $list->preferred()->id->value);
    }

    public function testEmptyListHasNoPreferredClip(): void
    {
        $list = new AudioClipList([]);

        self::assertTrue($list->isEmpty());
        $this->expectException(\LogicException::class);
        $list->preferred();
    }

    private function clip(string $id, AudioSource $source, string $date): AudioClip
    {
        $location = AudioSource::Legacy === $source ? AudioLocation::remote('https://example.org/a.mp3') : AudioLocation::fromString($id.'.mp3');

        return new AudioClip(AudioClipIdentifier::fromString($id), WordIdentifier::fromString('w1'), $location, '', $source, new \DateTimeImmutable($date));
    }
}
