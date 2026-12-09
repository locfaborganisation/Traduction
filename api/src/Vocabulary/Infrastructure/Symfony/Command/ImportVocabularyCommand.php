<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Symfony\Command;

use App\Speech\Domain\AudioClip\UseCase\RegisterLegacy\ClipRegisterLegacyRequest;
use App\Speech\Domain\AudioClip\UseCase\RegisterLegacy\ClipRegisterLegacyUseCase;
use App\Vocabulary\Domain\Category\ValueObject\CategoryCode;
use App\Vocabulary\Domain\Word\UseCase\Import\WordImportRequest;
use App\Vocabulary\Domain\Word\UseCase\Import\WordImportUseCase;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Importe les CSV `francais;phonetique;arabe[;urlAudio]` d'un dossier : un fichier = une categorie.
 * Idempotent : relancer la commande ne cree ni mot ni clip en double.
 */
#[AsCommand(name: 'app:vocabulary:import', description: 'Importe le vocabulaire depuis les fichiers CSV.')]
final class ImportVocabularyCommand extends Command
{
    public function __construct(
        private readonly WordImportUseCase $importWord,
        private readonly ClipRegisterLegacyUseCase $registerLegacyClip,
        private readonly string $defaultDirectory,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('dir', null, InputOption::VALUE_REQUIRED, 'Dossier contenant les fichiers CSV', $this->defaultDirectory);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $directory = $input->getOption('dir');
        $files = \is_string($directory) ? glob(rtrim($directory, '/').'/*.csv') : false;

        if (false === $files || [] === $files) {
            $io->error('Aucun fichier CSV trouve.');

            return Command::FAILURE;
        }
        sort($files);

        $created = 0;
        $existing = 0;
        $legacyClips = 0;
        $errors = 0;

        foreach ($files as $file) {
            $category = pathinfo($file, \PATHINFO_FILENAME);
            if (!CategoryCode::isValid($category)) {
                $io->warning(\sprintf('Fichier ignore, nom de categorie invalide : %s', basename($file)));
                ++$errors;
                continue;
            }

            foreach ($this->rows($file) as $lineNumber => $columns) {
                if (\count($columns) < 3 || '' === $columns[0] || '' === $columns[1] || '' === $columns[2]) {
                    $io->warning(\sprintf('%s ligne %d ignoree : 3 colonnes non vides attendues.', basename($file), $lineNumber));
                    ++$errors;
                    continue;
                }

                $word = $this->importWord->execute(new WordImportRequest($category, $columns[0], $columns[1], $columns[2]));
                $word->created ? ++$created : ++$existing;

                $audioUrl = $columns[3] ?? '';
                if ('' !== $audioUrl) {
                    $this->registerLegacyClip->execute(new ClipRegisterLegacyRequest($word->id->value, $audioUrl));
                    ++$legacyClips;
                }
            }
        }

        $io->success(\sprintf(
            '%d mots crees, %d deja presents, %d lignes avec un clip legacy, %d lignes ignorees.',
            $created,
            $existing,
            $legacyClips,
            $errors,
        ));

        return Command::SUCCESS;
    }

    /**
     * @return \Generator<int, list<string>> colonnes de chaque ligne non vide, indexees par numero de ligne
     */
    private function rows(string $file): \Generator
    {
        $lines = file($file, \FILE_IGNORE_NEW_LINES);
        if (false === $lines) {
            throw new \RuntimeException(\sprintf('Lecture impossible : %s', $file));
        }

        foreach ($lines as $index => $line) {
            $line = trim(0 === $index ? (string) preg_replace('/^\xEF\xBB\xBF/', '', $line) : $line);
            if ('' === $line) {
                continue;
            }

            yield $index + 1 => array_map('trim', explode(';', $line));
        }
    }
}
