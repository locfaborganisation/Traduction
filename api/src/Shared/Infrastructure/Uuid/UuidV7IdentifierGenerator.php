<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Uuid;

use App\Shared\Domain\Identifier\IdentifierGenerator;
use Symfony\Component\Uid\Uuid;

final readonly class UuidV7IdentifierGenerator implements IdentifierGenerator
{
    public function generate(): string
    {
        return Uuid::v7()->toRfc4122();
    }
}
