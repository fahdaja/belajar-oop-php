<?php

namespace App\Models;


class ProdukDigital extends Produk {

    private string $linkDownload;

    public function __construct(string $nama, int $harga, string $linkDownload){
        parent::__construct($nama, $harga, $linkDownload);
        $this->linkDownload = $linkDownload;
    }

    public function getLinkDownload(): string {
        return $this->linkDownload;
    }

    public function getInfo(): string {
        return parent::getInfo() . " (Digital)";
    }
}