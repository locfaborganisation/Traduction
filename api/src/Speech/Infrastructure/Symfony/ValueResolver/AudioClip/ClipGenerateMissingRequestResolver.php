<?php

declare(strict_types=1);

namespace App\Speech\Infrastructure\Symfony\ValueResolver\AudioClip;

use App\Shared\Infrastructure\Symfony\Http\JsonBodyDecoder;
use App\Speech\Domain\AudioClip\UseCase\GenerateMissing\ClipGenerateMissingRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

final readonly class ClipGenerateMissingRequestResolver implements ValueResolverInterface
{
    private const int DEFAULT_LIMIT = 20;

    public function __construct(private JsonBodyDecoder $body)
    {
    }

    /**
     * @return list<ClipGenerateMissingRequest>
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        if (ClipGenerateMissingRequest::class !== $argument->getType()) {
            return [];
        }

        $data = $this->body->decode($request);
        $limit = $data['limit'] ?? self::DEFAULT_LIMIT;

        // Une limite non entiere devient 0, ce que le validateur du domaine refuse.
        return [new ClipGenerateMissingRequest($this->body->string($data, 'voice'), \is_int($limit) ? $limit : 0)];
    }
}
