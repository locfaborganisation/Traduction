<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'audio_clip')]
#[ORM\Index(name: 'idx_audio_clip_word', columns: ['word_id'])]
class AudioClip
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: 'string', length: 36)]
        private string $id,
        #[ORM\Column(name: 'word_id', type: 'string', length: 36)]
        private string $wordId,
        #[ORM\Column(type: 'string', length: 255)]
        private string $location,
        #[ORM\Column(type: 'string', length: 40)]
        private string $voice,
        #[ORM\Column(type: 'string', length: 20)]
        private string $source,
        #[ORM\Column(name: 'created_at', type: 'datetime_immutable')]
        private \DateTimeImmutable $createdAt,
    ) {
    }

    public function location(): string
    {
        return $this->location;
    }
}
