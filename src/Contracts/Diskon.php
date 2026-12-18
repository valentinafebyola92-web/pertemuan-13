<?php

declare(strict_types=1);

namespace App\Contracts;

/**
 * Kontrak/abstraksi diskon untuk menerapkan DIP (Dependency Inversion Principle).
 */
interface Diskon
{
    public function hitung(float $total): float;
}
