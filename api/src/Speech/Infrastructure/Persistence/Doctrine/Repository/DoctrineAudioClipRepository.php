<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Persistence\Doctrine\Repository;

use App\Shared\Domain\Identifier\WordIdentifier;
use App\Speech\Domain\AudioClip\Entity\AudioClipRegister;
use App\Speech\Domain\AudioClip\Service\Command\AudioClipRegisterCommand;
use App\Speech\Domain\AudioClip\Service\Command\AudioClipRemoveCommand;
use App\Speech\Domain\AudioClip\Service\ExistenceVerification\AudioClipExistenceVerification;
use App\Speech\Domain\AudioClip\ValueObject\AudioLocation;
use App\Speech\Domain\AudioClip\ValueObject\AudioSource;
use App\Speech\Infrastructure\Persistence\Doctrine\Entity\AudioClip;
use App\Speech\Infrastructure\Persistence\Doctrine\Mapper\AudioClipRegisterMapper;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineAudioClipRepository implements AudioClipRegisterCommand, AudioClipRemoveCommand, AudioClipExistenceVerification
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private AudioClipRegisterMapper $registerMapper,
    ) {
    }

    public function register(AudioClipRegister $clip): void
    {
        $this->entityManager->persist($this->registerMapper->toEntity($clip));
        $this->entityManager->flush();
    }

    public function removeOfWord(WordIdentifier $wordId): array
    {
        $clips = $this->entityManager->getRepository(AudioClip::class)->findBy(['wordId' => $wordId->value]);

        $locations = [];
        foreach ($clips as $clip) {
            $locations[] = AudioLocation::fromString($clip->location());
            $this->entityManager->remove($clip);
        }
        $this->entityManager->flush();

        return $locations;
    }

    public function hasLegacyClip(WordIdentifier $wordId): bool
    {
        return null !== $this->entityManager->getRepository(AudioClip::class)->findOneBy([
            'wordId' => $wordId->value,
            'source' => AudioSource::Legacy->value,
        ]);
    }
}
