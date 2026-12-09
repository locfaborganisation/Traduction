<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\ValueObject;

/**
 * Fichier audio relisible par l'application (chemin local).
 */
final readonly class StoredAudio
{
    public function __construct(
        public string $path,
        public AudioFormat $format,
    ) {
    }
}
