<?php

declare(strict_types=1);

namespace App\Tests\Double;

use App\Shared\Domain\Exception\ResourceNotFound;
use App\Speech\Domain\AudioClip\Service\AudioStorage;
use App\Speech\Domain\AudioClip\ValueObject\AudioContent;
use App\Speech\Domain\AudioClip\ValueObject\AudioFileName;
use App\Speech\Domain\AudioClip\ValueObject\StoredAudio;

/**
 * Stockage en memoire ; open() materialise le fichier dans un dossier temporaire pour les reponses HTTP.
 */
final class InMemoryAudioStorage implements AudioStorage
{
    /** @var array<string, AudioContent> */
    private array $files = [];

    public function store(AudioFileName $name, AudioContent $content): void
    {
        $this->files[$name->value] = $content;
    }

    public function open(AudioFileName $name): StoredAudio
    {
        $content = $this->files[$name->value] ?? throw ResourceNotFound::audioFile($name->value);
        $path = sys_get_temp_dir().'/darija-test-'.$name->value;
        file_put_contents($path, $content->bytes);

        return new StoredAudio($path, $content->format);
    }

    public function remove(AudioFileName $name): void
    {
        unset($this->files[$name->value]);
    }

    public function has(string $file): bool
    {
        return isset($this->files[$file]);
    }

    public function count(): int
    {
        return \count($this->files);
    }
}
