<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\ValueObject;

enum AudioSource: string
{
    case Recorded = 'recorded';
    case Generated = 'generated';
    case Legacy = 'legacy';

    /**
     * Plus la priorite est haute, plus le clip est prefere : recorded > generated > legacy.
     */
    public function priority(): int
    {
        return match ($this) {
            self::Recorded => 3,
            self::Generated => 2,
            self::Legacy => 1,
        };
    }
}
