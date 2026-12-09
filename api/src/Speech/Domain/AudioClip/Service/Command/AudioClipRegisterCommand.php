<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\Service\Command;

use App\Speech\Domain\AudioClip\Entity\AudioClipRegister;

interface AudioClipRegisterCommand
{
    public function register(AudioClipRegister $clip): void;
}
