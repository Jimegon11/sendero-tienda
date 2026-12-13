<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ShippingStatus: string implements HasLabel
{
    case Pending = 'pending';
    case Shipped = 'shipped';
    case Delivered = 'delivered';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Pendiente',
            self::Shipped => 'Enviado',
            self::Delivered => 'Entregado',
        };
    }
}
