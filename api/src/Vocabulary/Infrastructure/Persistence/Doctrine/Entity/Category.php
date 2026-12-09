<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'category')]
class Category
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: 'string', length: 40)]
        private string $code,
        #[ORM\Column(type: 'string', length: 100)]
        private string $label,
    ) {
    }

    public function code(): string
    {
        return $this->code;
    }

    public function rename(string $label): void
    {
        $this->label = $label;
    }

    public function label(): string
    {
        return $this->label;
    }
}
