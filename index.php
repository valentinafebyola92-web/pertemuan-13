<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Contracts/Diskon.php';
require_once __DIR__ . '/src/Discounts/DiskonPelajar.php';
require_once __DIR__ . '/src/Discounts/DiskonMember.php';
require_once __DIR__ . '/src/Discounts/TanpaDiskon.php';
require_once __DIR__ . '/src/Services/Kasir.php';

use App\Discounts\DiskonMember;
use App\Discounts\DiskonPelajar;
use App\Discounts\TanpaDiskon;
use App\Services\Kasir;

$kasir = new Kasir(new TanpaDiskon());

$totalAwal = 100000.0;

echo 'Pelajar: ' . $kasir->bayar($totalAwal, new DiskonPelajar()) . PHP_EOL; // 90000
echo 'Member : ' . $kasir->bayar($totalAwal, new DiskonMember()) . PHP_EOL;  // 95000
echo 'Normal : ' . $kasir->bayar($totalAwal, new TanpaDiskon()) . PHP_EOL;   // 100000
