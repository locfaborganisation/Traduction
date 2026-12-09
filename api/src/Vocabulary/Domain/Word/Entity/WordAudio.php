<?php

declare(strict_types=1);

namespace App\Vocabulary\Domain\Word\Entity;

/**
 * Clip prefere d'un mot, tel que le voit le vocabulaire (la regle de preference vit dans Speech).
 */
final readonly class WordAudio
{
    public function __construct(
        public string $id,
        public string $location,
        public string $voice,
        public string $source,
    ) {
    }
}
