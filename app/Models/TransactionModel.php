<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table         = 'transactions';
    protected $primaryKey    = 'id_transaksi';
    protected $allowedFields = ['id_user', 'nomor_struk', 'tanggal_transaksi', 'total_harga', 'bayar_tunai', 'kembalian'];
    protected $useTimestamps = true;
    protected $updatedField  = '';

    public function generateNomorStruk(): string
    {
        $today = date('Ymd');
        $prefix = 'TRX-' . $today . '-';
        $countToday = $this->like('nomor_struk', $prefix, 'after')->countAllResults();
        return $prefix . str_pad((string) ($countToday + 1), 3, '0', STR_PAD_LEFT);
    }

    public function getTransactionsWithKasir()
    {
        return $this->select('transactions.*, users.nama_lengkap AS nama_kasir')
            ->join('users', 'users.id_user = transactions.id_user', 'left')
            ->orderBy('transactions.tanggal_transaksi', 'DESC')
            ->findAll();
    }

    public function getDailySalesChart(int $days = 7): array
    {
        return $this->select("DATE(tanggal_transaksi) as tanggal, SUM(total_harga) as omzet, COUNT(id_transaksi) as total_trx")
            ->where('tanggal_transaksi >=', date('Y-m-d 00:00:00', strtotime("-{$days} days")))
            ->groupBy('DATE(tanggal_transaksi)')
            ->orderBy('tanggal', 'ASC')
            ->findAll();
    }
}