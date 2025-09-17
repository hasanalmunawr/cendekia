<?php

namespace App\Enums;

enum ReturnBookStatus: string
{
    case RETURNED = "DiKembalikan";
    case CHECKED = "Pemgecekan";
    case FINE = "Denda";

    public static function options(): array
    {
        return collect(self::cases())->map(fn($item) => [
            'value' => $item->value,
            'label' => $item->label,
        ])->values()->toArray();
    }
}
