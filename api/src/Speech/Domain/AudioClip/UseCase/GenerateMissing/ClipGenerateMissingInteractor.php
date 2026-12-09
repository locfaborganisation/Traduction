<?php

declare(strict_types=1);

namespace App\Speech\Domain\AudioClip\UseCase\GenerateMissing;

use App\Speech\Domain\AudioClip\Exception\SpeechSynthesisFailed;
use App\Speech\Domain\AudioClip\Service\Query\SpokenWordQuery;
use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateRequest;
use App\Speech\Domain\AudioClip\UseCase\Generate\ClipGenerateUseCase;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\Service\ClipGenerateMissingPresenter;

/**
 * Chaque mot est genere par le use case unitaire, donc dans sa propre transaction :
 * un echec de synthese n'annule pas les clips deja produits.
 */
final readonly class ClipGenerateMissingInteractor implements ClipGenerateMissingUseCase
{
    public function __construct(
        private SpokenWordQuery $words,
        private ClipGenerateUseCase $generate,
    ) {
    }

    public function execute(ClipGenerateMissingRequest $request, ClipGenerateMissingPresenter $presenter): void
    {
        $generated = 0;
        $failed = 0;
        $discard = new DiscardingClipGeneratePresenter();

        foreach ($this->words->withoutAudio($request->limit) as $word) {
            try {
                $this->generate->execute(new ClipGenerateRequest($word->id->value, $request->voice), $discard);
                ++$generated;
            } catch (SpeechSynthesisFailed) {
                ++$failed;
            }
        }

        $presenter->present(new ClipGenerateMissingResponse($generated, $failed, $this->words->countWithoutAudio()));
    }
}
