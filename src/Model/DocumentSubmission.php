<?php

declare(strict_types=1);

namespace RossAddison\StorecoveClient\Model;

/**
 * Request body for POST /document_submissions — the current, non-deprecated
 * Storecove endpoint for sending a document (superseding the deprecated
 * InvoiceSubmission endpoint).
 */
final readonly class DocumentSubmission implements \JsonSerializable
{
    public function __construct(
        public SendableDocument $document,
        /** Either this or $receiveGuid is mandatory. */
        public ?int $legalEntityId = null,
        /** Either this or $legalEntityId is mandatory. */
        public ?string $receiveGuid = null,
        /** Exactly 36 characters if provided — deduplicates retries of this
         *  exact submission. Generate a fresh one per invoice; never reuse. */
        public ?string $idempotencyGuid = null,
        public ?Routing $routing = null,
    ) {
        if ($legalEntityId === null && $receiveGuid === null) {
            throw new \InvalidArgumentException(
                'DocumentSubmission needs either legalEntityId or receiveGuid.');
        }
        if ($idempotencyGuid !== null && strlen($idempotencyGuid) !== 36) {
            throw new \InvalidArgumentException(
                'idempotencyGuid must be exactly 36 characters.');
        }
    }

    #[\Override]
    public function jsonSerialize(): array
    {
        return array_filter([
            'document' => $this->document,
            'legalEntityId' => $this->legalEntityId,
            'receiveGuid' => $this->receiveGuid,
            'idempotencyGuid' => $this->idempotencyGuid,
            'routing' => $this->routing,
        ], static fn (mixed $v): bool => $v !== null);
    }
}
