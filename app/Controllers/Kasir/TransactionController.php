<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\TransactionDetailModel;
use App\Models\TransactionModel;

class TransactionController extends BaseController
{
    protected ProductModel $productModel;
    protected TransactionModel $trxModel;
    protected TransactionDetailModel $detailModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->trxModel     = new TransactionModel();
        $this->detailModel  = new TransactionDetailModel();
    }

    // Halaman POS Kasir
    public function index()
    {
        return view('kasir/transaksi', [
            'title'       => 'Transaksi Penjualan Kasir',
            'products'    => $this->productModel->where('stok >', 0)->where('status', 'tersedia')->findAll(),
            'nomor_struk' => $this->trxModel->generateNomorStruk(),
        ]);
    }

    // Proses Simpan Transaksi & Potong Stok Otomatis
    public function store()
    {
        $items      = $this->request->getPost('items'); // Format array: [['id_produk' => 1, 'qty' => 2], ...]
        $bayarTunai = (float) $this->request->getPost('bayar_tunai');
        $idUser     = session()->get('id_user') ?? 2; // Fallback ke ID 2 (kasir seeder) jika auth belum aktif

        if (empty($items) || !is_array($items)) {
            return redirect()->back()->with('error', 'Keranjang belanja masih kosong.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $totalHarga  = 0;
            $detailBatch = [];

            foreach ($items as $item) {
                $idProduk = (int) ($item['id_produk'] ?? 0);
                $qty      = (int) ($item['qty'] ?? 0);
                if ($qty <= 0) continue;

                $produk = $this->productModel->find($idProduk);
                if (!$produk || $produk['stok'] < $qty) {
                    throw new \RuntimeException("Stok produk " . ($produk['nama_produk'] ?? '') . " tidak mencukupi.");
                }

                $hargaSatuan = (float) $produk['harga_jual'];
                $subtotal    = $hargaSatuan * $qty;
                $totalHarga += $subtotal;

                $detailBatch[] = [
                    'id_produk'    => $idProduk,
                    'qty'          => $qty,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal'     => $subtotal,
                ];

                // Kurangi stok & update status otomatis jika habis
                $sisaStok = $produk['stok'] - $qty;
                $this->productModel->update($idProduk, [
                    'stok'   => $sisaStok,
                    'status' => $sisaStok > 0 ? 'tersedia' : 'habis',
                ]);
            }

            if ($bayarTunai < $totalHarga) {
                throw new \RuntimeException('Nominal pembayaran tunai kurang dari total belanja.');
            }

            $nomorStruk = $this->trxModel->generateNomorStruk();
            $idTransaksi = $this->trxModel->insert([
                'id_user'           => $idUser,
                'nomor_struk'       => $nomorStruk,
                'tanggal_transaksi' => date('Y-m-d H:i:s'),
                'total_harga'       => $totalHarga,
                'bayar_tunai'       => $bayarTunai,
                'kembalian'         => $bayarTunai - $totalHarga,
            ], true);

            foreach ($detailBatch as &$row) {
                $row['id_transaksi'] = $idTransaksi;
            }
            $this->detailModel->insertBatch($detailBatch);

            $db->transCommit();
            return redirect()->to(url_to('kasir.transaksi.struk', $idTransaksi))
                ->with('success', 'Transaksi berhasil disimpan.');
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    // Halaman Cetak Struk Thermal
    public function receipt($idTransaksi)
    {
        $transaksi = $this->trxModel->select('transactions.*, users.nama_lengkap AS nama_kasir')
            ->join('users', 'users.id_user = transactions.id_user', 'left')
            ->find($idTransaksi);

        if (!$transaksi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data struk tidak ditemukan.');
        }

        return view('kasir/cetak_struk', [
            'title'     => 'Cetak Struk ' . $transaksi['nomor_struk'],
            'transaksi' => $transaksi,
            'details'   => $this->detailModel->getDetailsByTransaction((int) $idTransaksi),
        ]);
    }

    // Halaman Riwayat Transaksi Kasir
    public function history()
    {
        return view('kasir/riwayat', [
            'title'        => 'Riwayat Transaksi Penjualan',
            'transactions' => $this->trxModel->getTransactionsWithKasir(),
        ]);
    }
}