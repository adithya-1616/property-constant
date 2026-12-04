<?php

use Pbo\Marketplace\ProdukElektronik;

require_once __DIR__ . '/ProdukElektronik.php';

// Membuat objek
$produk = new ProdukElektronik();

$produk->setKode('P0001')
       ->setNama('Laptop')
       ->setHarga(10000000)
       ->setStok(5);

// Menampilkan hasil
echo "Produk: " . $produk->getNama();
echo "<br>";

echo "Harga: Rp. " . number_format($produk->getHarga(), 0, ',', '.');
echo "<br>";

echo "Stok: " . $produk->getStok();
echo "<br>";

echo "Pajak: " . $produk->pajak() . "%";
echo "<br>";

echo "Total harga setelah pajak: Rp. " . number_format($produk->total(), 0, ',', '.');
echo "<br>";

echo "Garansi: " . $produk->garansi();

?>