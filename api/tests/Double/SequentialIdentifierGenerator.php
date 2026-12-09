<?php

declare(strict_types=1);

namespace App\Tests\Double;

use App\Shared\Domain\Identifier\IdentifierGenerator;

final class SequentialIdentifierGenerator implements IdentifierGenerator
{
    private int $counter = 0;

    public function generate(): string
    {
        return \sprintf('id-%04d', ++$this->counter);
    }
}
