<?php

declare(strict_types=1);

namespace App\Tests\Double;

use App\Shared\Domain\Clock\Clock;

final class FixedClock implements Clock
{
    public function __construct(private \DateTimeImmutable $now = new \DateTimeImmutable('2026-01-15 10:00:00'))
    {
    }

    public function advance(string $modifier): void
    {
        $this->now = $this->now->modify($modifier);
    }

    public function now(): \DateTimeImmutable
    {
        return $this->now;
    }
}
