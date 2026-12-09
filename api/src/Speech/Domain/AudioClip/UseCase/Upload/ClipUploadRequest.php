<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\Upload;

final readonly class ClipUploadRequest
{
    public function __construct(
        public string $wordId,
        public string $bytes,
        public string $mimeType,
    ) {
    }
}
