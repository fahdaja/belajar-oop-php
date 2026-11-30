<?php

namespace App\Services;


use App\Models\Produk;
use App\Models\ProdukFisik;
use App\Interfaces\PembayaranInterface;

class Keranjang {
    private array $items = [];
    private int $diskonPersen = 0;
    private int $tarifOngkirPerKg = 0;

    public function tambah(Produk $produk): void {
        $this->items[] = $produk;
    }

    public function hitungTotal(): int {
        $total = 0; 
        // hitung jumlah produk yang dimasukan keranjang
        foreach($this->items as $item){
                $total += $item->getHarga();
            }
            
        // hitung dan kurangi diskon produk
        if($this->diskonPersen > 0){
            $potongan = (int) ($total * $this->diskonPersen / 100);
            $total -= $potongan;
        }
        
        return $total;
    }

    public function terapkanDiskon(int $persen): void {
        if($persen < 0 || $persen > 100) {
            throw new \InvalidArgumentException("Diskon harus antara 0 sampai 100%!");
        }
        $this->diskonPersen = $persen;
    }

    public function terapkanOngkir(int $tarifPerKg): void {
        if($tarifPerKg < 0 ){
            throw new \InvalidArgumentException("Tarif ongkir tidak boleh negatif");
        }
        $this->tarifOngkirPerKg = $tarifPerKg;
    }


    public function hitungTotalOngkir(): int {
        $totalOngkir = 0;
        if($this->tarifOngkirPerKg > 0){
            foreach($this->items as $item){
                if($item instanceof ProdukFisik ){
                    $totalOngkir += $item->hitungOngkir($this->tarifOngkirPerKg);
                }
            }
        }
        return $totalOngkir;
    }

    public function hitungGrandTotal(): int{
        return $this->hitungTotal() + $this->hitungTotalOngkir();
    }

    public function tampilkanIsi(): void {

        echo "=== Isi Keranjang\n";
        foreach($this->items as $item){
            echo "- " . $item->getInfo() . "\n";
            if ($item instanceof ProdukFisik && $this->tarifOngkirPerKg > 0) {
            $ongkir = $item->hitungOngkir($this->tarifOngkirPerKg);
            echo "  └ Ongkir: Rp" . number_format($ongkir, 0, ',', '.') . "\n";
        }
    }

        if($this->diskonPersen > 0){
            echo " Diskon     : {$this->diskonPersen}%\n";
        }

        $totalOngkir = $this->hitungTotalOngkir();
        echo "Total Ongkir: Rp" . number_format($totalOngkir, 0, ',', '.') . "\n";

        $grandTotal = $this->hitungGrandTotal();
        echo "Total Bayar : Rp" . number_format($grandTotal, 0, ',', '.' ) . "\n";
        echo "================\n";
    }

    public function checkout(PembayaranInterface $metode): void {
        $grandTotal = $this->hitungGrandTotal();
        echo "Pembayaran " . number_format($grandTotal, 0, ',', '.') . " via {$metode->bayar($grandTotal)} berhasil";
        }
    }