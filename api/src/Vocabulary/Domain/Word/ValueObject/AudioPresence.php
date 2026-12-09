<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\ValueObject;

enum AudioPresence: string
{
    case Any = '';
    case With = 'true';
    case Without = 'false';
}
