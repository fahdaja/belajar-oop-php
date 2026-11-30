<?php

namespace App\Services;

use App\Interfaces\PembayaranInterface;

class Ewallet implements PembayaranInterface {
    public function bayar(int $jumlah): string {
        return "Pembayaran Rp". number_format($jumlah, 0, ',', '.') . " via Ewallet berhasil.";
    }
}