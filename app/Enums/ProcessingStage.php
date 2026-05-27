<?php

namespace App\Enums;

enum ProcessingStage: string
{
    case Washing = 'washing';
    case Cutting = 'cutting';
    case Cooking = 'cooking';
    case Packaging = 'packaging';

    public function order(): int
    {
        return match ($this) {
            self::Washing => 1,
            self::Cutting => 2,
            self::Cooking => 3,
            self::Packaging => 4,
        };
    }

    public function temperatureThreshold(): float
    {
        return match ($this) {
            self::Washing => 40.0,
            self::Cutting => 25.0,
            self::Cooking => 100.0,
            self::Packaging => 20.0,
        };
    }
}