<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PaymentStatus: string implements HasLabel, HasColor
{
    case LUNAS = 'lunas';
    case BELUM_LUNAS = 'belum_lunas';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::LUNAS => 'Lunas',
            self::BELUM_LUNAS => 'Belum Lunas',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::LUNAS => 'success',
            self::BELUM_LUNAS => 'danger',
        };
    }
}