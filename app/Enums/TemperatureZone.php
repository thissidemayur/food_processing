<?php

namespace App\Enums;

enum TemperatureZone: string
{
    case Frozen = 'frozen';    // < -18°C
    case Chilled = 'chilled';   // 0–4°C
    case Ambient = 'ambient';   // 15–25°C
}