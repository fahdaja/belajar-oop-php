<?php

namespace App\Interfaces;


interface PembayaranInterface {
    public function bayar(int $jumlah): string;
}