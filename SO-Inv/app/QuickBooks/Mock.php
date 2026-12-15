<?php

declare(strict_types=1);

namespace QuickBooks;

final class Mock implements Transport
{
    public array $sent = [];
    public function __construct(private array $responses) {}

    public function exchange(string $xml): string
    {
        requireSafe(PHP_SAPI === 'cli' && count($this->responses) > 0, 'Mock response unavailable.');
        $this->sent[] = $xml;
        return array_shift($this->responses);
    }
}
