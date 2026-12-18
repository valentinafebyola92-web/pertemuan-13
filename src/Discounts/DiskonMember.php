<?php

declare(strict_types=1);

namespace App\Discounts;

use App\Contracts\Diskon;

/**
 * Diskon member berupa potongan tetap Rp 5.000.
 */
final class DiskonMember implements Diskon
{
    public function hitung(float $total): float
    {
        return max(0.0, $total - 5000.0);
    }
}
