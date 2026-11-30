<?php

namespace App\Models;



class Produk {

    protected string $nama;
    protected int $harga;

    // buat constructor produk

    public function __construct(string $nama, int $harga){
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function getHarga(): int {
        return $this->harga;
    }

    public function setHarga(int $harga){
        if ($harga < 0){
            throw new \InvalidArgumentException("Harga tidak boleh negatif");
        }
        $this->setHarga($harga);
    }

    public function getInfo(): string{
        return "{$this->nama} - Rp" . number_format($this->harga, 0, ',', '.');
    }

}