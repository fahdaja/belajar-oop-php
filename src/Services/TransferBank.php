<?php

namespace App\Services;

use App\Interfaces\PembayaranInterface;

class TransferBank implements PembayaranInterface{
    public function bayar(int $jumlah): string {
        return "Pembayaran Rp" . number_format($jumlah, 0, ',', '.') . " via Transer Bank berhasil.";
    }
}