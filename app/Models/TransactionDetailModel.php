<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionDetailModel extends Model
{
    protected $table         = 'transaction_details';
    protected $primaryKey    = 'id_detail';
    protected $allowedFields = ['id_transaksi', 'id_produk', 'qty', 'harga_satuan', 'subtotal'];

    public function getDetailsByTransaction(int $idTransaksi)
    {
        return $this->select('transaction_details.*, products.kode_produk, products.nama_produk')
            ->join('products', 'products.id_produk = transaction_details.id_produk', 'left')
            ->where('id_transaksi', $idTransaksi)
            ->findAll();
    }
}