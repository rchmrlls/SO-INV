<?php

declare(strict_types=1);

namespace QuickBooks;

interface Transport
{
    public function exchange(string $xml): string;
}
