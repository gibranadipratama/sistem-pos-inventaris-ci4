<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\TransactionModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $trxModel     = new TransactionModel();
        $productModel = new ProductModel();
        $today        = date('Y-m-d');
        $month        = date('Y-m');

        $omzetHariIni = $trxModel->selectSum('total_harga')
            ->like('tanggal_transaksi', $today, 'after')
            ->first()['total_harga'] ?? 0;

        $omzetBulanIni = $trxModel->selectSum('total_harga')
            ->like('tanggal_transaksi', $month, 'after')
            ->first()['total_harga'] ?? 0;

        $data = [
            'title'           => 'Dashboard Laporan Penjualan',
            'omzet_hari_ini'  => $omzetHariIni,
            'omzet_bulan_ini' => $omzetBulanIni,
            'transaksi_hari'  => $trxModel->like('tanggal_transaksi', $today, 'after')->countAllResults(),
            'stok_menipis'    => $productModel->where('stok <=', 5)->findAll(),
            'grafik_harian'   => $trxModel->getDailySalesChart(7),
        ];

        return view('admin/dashboard', $data);
    }
}