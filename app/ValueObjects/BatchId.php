<?php

namespace App\ValueObjects;

use InvalidArgumentException;

final class BatchId
{
    private function __construct(
        public readonly string $value
    ) {
    }

    public static function generate(): self
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        $random = strtoupper(substr(uniqid(), -6));

        return new self("BATCH-{$year}{$month}-{$random}");
    }

    public static function fromString(string $value): self
    {
        if (!preg_match('/^BATCH-\d{6}-[A-Z0-9]{6}$/', $value)) {
            throw new InvalidArgumentException("Invalid batch ID format: {$value}");
        }

        return new self($value);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}