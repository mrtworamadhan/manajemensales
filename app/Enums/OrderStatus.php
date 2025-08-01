<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OrderStatus: string implements HasLabel, HasColor
{
    case PENDING = 'pending';
    case DITERIMA = 'diterima';
    case DIPROSES = 'diproses';
    case DIKIRIM = 'dikirim';
    case SELESAI = 'selesai';
    case DIBATALKAN = 'dibatalkan';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::DITERIMA => 'Diterima',
            self::DIPROSES => 'Diproses',
            self::DIKIRIM => 'Dikirim',
            self::SELESAI => 'Selesai',
            self::DIBATALKAN => 'Dibatalkan',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::DITERIMA, self::DIPROSES => 'info',
            self::DIKIRIM => 'primary',
            self::SELESAI => 'success',
            self::DIBATALKAN => 'danger',
        };
    }
}