<?php

declare(strict_types=1);

namespace RossAddison\StorecoveClient\Model;

/**
 * Specifies where a submitted document is to be sent — electronic
 * routing identifiers, plain email addresses, or (via
 * $clearWithoutSending) a signal that the caller will deliver the
 * document itself and only wants Storecove's clearing evidence.
 */
final readonly class Routing implements \JsonSerializable
{
    /**
     * @param list<RoutingIdentifier> $eIdentifiers
     * @param list<string> $emails the recipient's email addresses,
     *                             used only if no identifier in
     *                             $eIdentifiers can be routed
     */
    public function __construct(
        public array $eIdentifiers = [],
        public array $emails = [],
        public ?bool $clearWithoutSending = null,
    ) {}

    #[\Override]
    public function jsonSerialize(): array
    {
        return array_filter([
            'eIdentifiers' => $this->eIdentifiers === [] ? null : $this->eIdentifiers,
            'emails' => $this->emails === [] ? null : $this->emails,
            'clearWithoutSending' => $this->clearWithoutSending,
        ], static fn (mixed $v): bool => $v !== null);
    }
}
