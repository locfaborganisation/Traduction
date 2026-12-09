<?php

declare(strict_types=1);

namespace App\Shared\Domain\Exception;

/**
 * Un service externe (synthese vocale...) a echoue : mappe sur un 502.
 */
abstract class ExternalServiceFailed extends \RuntimeException
{
}
