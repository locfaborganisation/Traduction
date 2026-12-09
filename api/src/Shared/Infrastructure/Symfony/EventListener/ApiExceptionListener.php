<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Symfony\EventListener;

use App\Shared\Domain\Exception\ExternalServiceFailed;
use App\Shared\Domain\Exception\ResourceNotFound;
use App\Shared\Domain\Exception\ValidationFailed;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

/**
 * Traduit toute exception en reponse JSON { "error" } ou { "errors" }.
 */
#[AsEventListener(event: 'kernel.exception')]
final readonly class ApiExceptionListener
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    public function __invoke(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        $event->setResponse(match (true) {
            $exception instanceof ValidationFailed => new JsonResponse(['errors' => $exception->errors], Response::HTTP_UNPROCESSABLE_ENTITY),
            $exception instanceof ResourceNotFound => new JsonResponse(['error' => $exception->getMessage()], Response::HTTP_NOT_FOUND),
            $exception instanceof ExternalServiceFailed => $this->externalFailure($exception),
            $exception instanceof HttpExceptionInterface => new JsonResponse(
                ['error' => $this->httpMessage($exception)],
                $exception->getStatusCode(),
                $exception->getHeaders(),
            ),
            default => $this->internalFailure($exception),
        });
    }

    private function externalFailure(ExternalServiceFailed $exception): JsonResponse
    {
        $this->logger->error($exception->getMessage(), ['exception' => $exception]);

        return new JsonResponse(['error' => $exception->getMessage()], Response::HTTP_BAD_GATEWAY);
    }

    private function internalFailure(\Throwable $exception): JsonResponse
    {
        $this->logger->critical($exception->getMessage(), ['exception' => $exception]);

        return new JsonResponse(['error' => 'Erreur interne du serveur.'], Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    private function httpMessage(HttpExceptionInterface $exception): string
    {
        return match ($exception->getStatusCode()) {
            Response::HTTP_NOT_FOUND => 'Ressource introuvable.',
            Response::HTTP_METHOD_NOT_ALLOWED => 'Methode non autorisee.',
            default => '' !== $exception->getMessage() ? $exception->getMessage() : 'Erreur.',
        };
    }
}
