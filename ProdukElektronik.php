<?php

namespace Pbo\Marketplace;

require_once __DIR__ . '/PropertyConstant.php';

class ProdukElektronik extends Produk
{
    public function garansi()
    {
        return "Garansi produk elektronik 1 tahun.";
    }
}