<?php

declare(strict_types=1);

namespace RossAddison\StorecoveClient\Model;

/**
 * A single electronic routing identifier — Storecove's "RoutingIdentifier"
 * schema. Used inside {@see Routing::$eIdentifiers} to address a document
 * to a participant on the Peppol or DBNAlliance network (or, via $role,
 * a Spanish B2G recipient).
 */
final readonly class RoutingIdentifier implements \JsonSerializable
{
    public function __construct(
        public string $scheme,
        public string $id,
        public ?string $role = null,
    ) {}

    #[\Override]
    public function jsonSerialize(): array
    {
        return array_filter([
            'scheme' => $this->scheme,
            'id' => $this->id,
            'role' => $this->role,
        ], static fn (mixed $v): bool => $v !== null);
    }
}
