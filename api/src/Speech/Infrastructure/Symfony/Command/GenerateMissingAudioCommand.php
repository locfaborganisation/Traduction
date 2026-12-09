<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Symfony\Command;

use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingRequest;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingUseCase;
use App\Speech\Domain\Voice\ValueObject\Voice;
use App\Speech\Presentation\Console\ClipGenerateMissingConsolePresenter;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:audio:generate-missing', description: 'Genere les clips audio des mots qui n\'en ont aucun.')]
final class GenerateMissingAudioCommand extends Command
{
    public function __construct(private readonly ClipGenerateMissingUseCase $useCase)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('voice', null, InputOption::VALUE_REQUIRED, 'Code de la voix', Voice::Mouna->value)
            ->addOption('limit', null, InputOption::VALUE_REQUIRED, 'Mots traites par lot (1 a 100)', '20')
            ->addOption('all', null, InputOption::VALUE_NONE, 'Enchaine les lots jusqu\'a ce qu\'il ne reste plus rien ou que plus rien ne passe');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $voice = $input->getOption('voice');
        $limit = $input->getOption('limit');
        $request = new ClipGenerateMissingRequest(\is_string($voice) ? $voice : '', \is_string($limit) ? (int) $limit : 0);

        do {
            $presenter = new ClipGenerateMissingConsolePresenter();
            $this->useCase->execute($request, $presenter);
            $result = $presenter->response();

            $io->writeln(\sprintf('%d generes, %d echecs, %d restants.', $result->generated, $result->failed, $result->remaining));
        } while ($input->getOption('all') && $result->generated > 0 && $result->remaining > 0);

        return 0 === $result->failed ? Command::SUCCESS : Command::FAILURE;
    }
}
