<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Storage;

use App\Shared\Domain\Exception\ResourceNotFound;
use App\Speech\Domain\AudioClip\Service\AudioStorage;
use App\Speech\Domain\AudioClip\ValueObject\AudioContent;
use App\Speech\Domain\AudioClip\ValueObject\AudioFileName;
use App\Speech\Domain\AudioClip\ValueObject\StoredAudio;

/**
 * Fichiers sur disque (volume docker), dans un dossier plat.
 */
final readonly class LocalAudioStorage implements AudioStorage
{
    public function __construct(private string $directory)
    {
    }

    public function store(AudioFileName $name, AudioContent $content): void
    {
        if (!is_dir($this->directory) && !@mkdir($this->directory, 0o775, true) && !is_dir($this->directory)) {
            throw new \RuntimeException(\sprintf('Impossible de creer le dossier audio "%s".', $this->directory));
        }

        if (false === file_put_contents($this->pathOf($name), $content->bytes)) {
            throw new \RuntimeException(\sprintf('Impossible d\'ecrire le fichier audio "%s".', $name->value));
        }
    }

    public function open(AudioFileName $name): StoredAudio
    {
        $path = $this->pathOf($name);
        if (!is_file($path)) {
            throw ResourceNotFound::audioFile($name->value);
        }

        return new StoredAudio($path, $name->format());
    }

    public function remove(AudioFileName $name): void
    {
        $path = $this->pathOf($name);
        if (is_file($path)) {
            unlink($path);
        }
    }

    private function pathOf(AudioFileName $name): string
    {
        return rtrim($this->directory, '/').'/'.$name->value;
    }
}
