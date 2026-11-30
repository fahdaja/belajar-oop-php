<?php

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/'; // Pakai __DIR__ . '/' karena index.php ada di dalam folder src/

    if (strncmp($prefix, $class, strlen($prefix)) === 0) {
        $relativeClass = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
});


use App\Models\ProdukFisik;
use App\Models\ProdukDigital;
use App\Services\Ewallet;
use App\Services\Keranjang;
use App\Services\TransferBank;
use App\Services\Qris;

$laptop = new ProdukFisik("Laptop Gaming", 1500000, 2.5);
$ebook = new ProdukDigital("E-book PHP OOP", 75000, "https://linkdownloadnya.om/ebook");


$keranjang = new Keranjang();
$keranjang->tambah($laptop);
$keranjang->tambah($ebook);
$keranjang->terapkanDiskon(5);
$keranjang->terapkanOngkir(10000);
$keranjang->tampilkanIsi();
$keranjang->checkout(new Qris());

