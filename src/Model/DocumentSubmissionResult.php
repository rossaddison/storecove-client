<?php

declare(strict_types=1);

namespace RossAddison\StorecoveClient\Model;

/**
 * Response body from POST /document_submissions — just a submission GUID,
 * used to later look up delivery evidence or correlate a webhook callback.
 */
final readonly class DocumentSubmissionResult
{
    public function __construct(
        public string $guid,
    ) {}

    /**
     * @param array{guid: string} $json
     */
    public static function fromArray(array $json): self
    {
        return new self(guid: $json['guid']);
    }
}
