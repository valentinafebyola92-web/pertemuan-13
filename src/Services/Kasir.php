<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Diskon;

/**
 * Service Kasir bergantung pada abstraksi Diskon (DIP) dan menerima
 * dependensi melalui constructor/method injection (DI).
 */
final class Kasir
{
    public function __construct(
        private readonly ?Diskon $defaultDiskon = null
    ) {
    }

    public function bayar(float $total, ?Diskon $diskon = null): float
    {
        $strategiDiskon = $diskon ?? $this->defaultDiskon;

        if ($strategiDiskon === null) {
            return $total;
        }

        return $strategiDiskon->hitung($total);
    }
}
