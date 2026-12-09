<?php

declare(strict_types=1);

namespace App\Shared\Presentation\Json;

/**
 * Construit l'URL publique d'un clip : un emplacement distant est renvoye tel quel,
 * un fichier stocke localement est servi sous /audio/{fichier}.
 */
final readonly class AudioUrlFormatter
{
    public function __construct(private string $publicBaseUrl)
    {
    }

    public function format(string $location): string
    {
        if (str_starts_with($location, 'http://') || str_starts_with($location, 'https://')) {
            return $location;
        }

        return \sprintf('%s/audio/%s', rtrim($this->publicBaseUrl, '/'), $location);
    }
}
