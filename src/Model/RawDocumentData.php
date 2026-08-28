<?php

declare(strict_types=1);

namespace RossAddison\StorecoveClient\Model;

/**
 * A pre-built document handed to Storecove as-is, rather than assembled by
 * Storecove from a structured Invoice object. This app generates its own
 * compliant UBL 2.4 XML (see PeppolUblXml in rossaddison/invoice), so this
 * is the path used here: base64-encode that XML and let Storecove parse it
 * directly, instead of re-modelling Storecove's Invoice schema.
 *
 * Deliberately omits the API's "parse" field — Storecove's own spec marks
 * it DEPRECATED and ignored, so there is nothing to model.
 */
final readonly class RawDocumentData implements \JsonSerializable
{
    public function __construct(
        /** Base64-encoded document content (min. 5 characters). */
        public string $document,
        /** @var 'ubl'|'cii'|'idoc'|'setu14'|null */
        public ?string $parseStrategy = 'ubl',
    ) {}

    #[\Override]
    public function jsonSerialize(): array
    {
        return array_filter([
            'document' => $this->document,
            'parseStrategy' => $this->parseStrategy,
        ], static fn (mixed $v): bool => $v !== null);
    }
}
