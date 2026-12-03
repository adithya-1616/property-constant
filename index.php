
<?php

use Pbo\Marketplace\Produk;

// Panggil file Property Constant
require_once __DIR__ . '/Property-Constant.php';

// Object
$produk = new Produk();

$produk->setKode('P0001')
       ->setNama('Laptop')
       ->setHarga(10000000)
       ->setStok(5);

// Hasil
echo "Produk: " . $produk->getNama();
echo "<br/>";

echo "Harga: Rp. " . $produk->getHarga();
echo "<br/>";

echo "Stok: " . $produk->getStok();
echo "<br/>";

echo "Pajak: " . $produk->pajak() . "%";
echo "<br/>";

echo "Total harga setelah pajak: Rp. " . $produk->total();

