<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'word')]
#[ORM\UniqueConstraint(name: 'uniq_word_category_french_arabic', columns: ['category_code', 'french', 'arabic'])]
#[ORM\Index(name: 'idx_word_category', columns: ['category_code'])]
class Word
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: 'string', length: 36)]
        private string $id,
        #[ORM\Column(name: 'category_code', type: 'string', length: 40)]
        private string $categoryCode,
        #[ORM\Column(type: 'string', length: 255)]
        private string $french,
        #[ORM\Column(type: 'string', length: 255)]
        private string $phonetic,
        #[ORM\Column(type: 'string', length: 255)]
        private string $arabic,
    ) {
    }

    public function id(): string
    {
        return $this->id;
    }

    public function change(string $categoryCode, string $french, string $phonetic, string $arabic): void
    {
        $this->categoryCode = $categoryCode;
        $this->french = $french;
        $this->phonetic = $phonetic;
        $this->arabic = $arabic;
    }
}
