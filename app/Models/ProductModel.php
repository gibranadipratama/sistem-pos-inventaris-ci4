<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id_produk';
    protected $allowedFields = ['id_kategori', 'kode_produk', 'nama_produk', 'harga_jual', 'stok', 'status'];
    protected $useTimestamps = true;

    public function getProductsWithCategory()
    {
        return $this->select('products.*, categories.nama_kategori')
            ->join('categories', 'categories.id_kategori = products.id_kategori', 'left')
            ->orderBy('products.id_produk', 'DESC')
            ->findAll();
    }

    public function generateKodeProduk(): string
    {
        $last = $this->orderBy('id_produk', 'DESC')->first();
        $nextNum = $last ? ((int) substr($last['kode_produk'], 4)) + 1 : 1;
        return 'PRD-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
    }
}