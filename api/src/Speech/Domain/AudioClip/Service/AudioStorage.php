<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\Service;

use App\Speech\Domain\AudioClip\ValueObject\AudioContent;
use App\Speech\Domain\AudioClip\ValueObject\AudioFileName;
use App\Speech\Domain\AudioClip\ValueObject\StoredAudio;

interface AudioStorage
{
    public function store(AudioFileName $name, AudioContent $content): void;

    /**
     * @throws \App\Shared\Domain\Exception\ResourceNotFound
     */
    public function open(AudioFileName $name): StoredAudio;

    /**
     * Sans effet si le fichier n'existe pas.
     */
    public function remove(AudioFileName $name): void;
}
