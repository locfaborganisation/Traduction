<?php

declare(strict_types=1);

namespace App\Speech\Domain\Voice\ValueObject;

enum Voice: string
{
    case Mouna = 'ar-MA-MounaNeural';
    case Jamal = 'ar-MA-JamalNeural';

    public function label(): string
    {
        return match ($this) {
            self::Mouna => 'Mouna (féminin, marocain)',
            self::Jamal => 'Jamal (masculin, marocain)',
        };
    }

    public function gender(): string
    {
        return match ($this) {
            self::Mouna => 'female',
            self::Jamal => 'male',
        };
    }
}
