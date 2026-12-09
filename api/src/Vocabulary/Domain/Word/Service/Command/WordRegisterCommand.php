<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Service\Command;

use App\Vocabulary\Domain\Word\Entity\WordRegister;

interface WordRegisterCommand
{
    public function register(WordRegister $word): void;
}
