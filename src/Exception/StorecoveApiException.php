<?php

declare(strict_types=1);

namespace RossAddison\StorecoveClient\Exception;

/**
 * Thrown when Storecove responds with a non-2xx status. Carries the raw
 * response body so a caller can surface Storecove's own error detail
 * (e.g. a validation message) rather than just an HTTP status code.
 */
final class StorecoveApiException extends \RuntimeException
{
    public function __construct(
        public readonly int $statusCode,
        public readonly string $responseBody,
    ) {
        parent::__construct(
            "Storecove API responded {$statusCode}: {$responseBody}");
    }
}
