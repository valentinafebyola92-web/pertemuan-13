<?php

declare(strict_types=1);

namespace App\Discounts;

use App\Contracts\Diskon;

/**
 * Strategi default tanpa potongan (mengurangi null/kondisional berulang).
 */
final class TanpaDiskon implements Diskon
{
    public function hitung(float $total): float
    {
        return $total;
    }
}
