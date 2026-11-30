<?php

namespace App\Models;

class ProdukFisik extends Produk {

    private float $beratKg;

    // buat constructor

    public function __construct(string $nama, int $harga, float $beratKg){

        parent::__construct($nama, $harga ); // panggil constructor induk
        $this->beratKg = $beratKg;
    }

    public function getBeratKg(){
        return $this->beratKg;
    }

    public function hitungOngkir(int $tarifPerKg): int{
        return (int) ceil($this->beratKg * $tarifPerKg);
    }


    public function getInfo(): string {
       return parent::getInfo(). " (Fisik, {$this->beratKg} kg)";
    }

}