<?php

declare(strict_types=1);

namespace RossAddison\StorecoveClient\Model;

/**
 * The document payload of a {@see DocumentSubmission}. Storecove's schema
 * also allows structured invoice/order/report objects here — this app only
 * ever sends its own pre-built UBL 2.4 XML via $rawDocumentData, so those
 * are deliberately not modelled.
 */
final readonly class SendableDocument implements \JsonSerializable
{
    private const array VALID_DOCUMENT_TYPES = [
        'enveloped_data', 'invoice', 'invoice_response', 'cdar', 'ppf_cdar',
        'invoice_report', 'order', 'fr_e_report', 'payment_received_notification',
    ];

    public function __construct(
        public string $documentType,
        public ?RawDocumentData $rawDocumentData = null,
    ) {
        if (!in_array($documentType, self::VALID_DOCUMENT_TYPES, true)) {
            throw new \InvalidArgumentException("Invalid documentType: {$documentType}");
        }
    }

    #[\Override]
    public function jsonSerialize(): array
    {
        return array_filter([
            'documentType' => $this->documentType,
            'rawDocumentData' => $this->rawDocumentData,
        ], static fn (mixed $v): bool => $v !== null);
    }
}
