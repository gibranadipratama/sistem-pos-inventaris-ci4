<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    protected ProductModel $productModel;
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        return view('admin/produk/index', [
            'title'       => 'Manajemen Produk & Stok',
            'products'    => $this->productModel->getProductsWithCategory(),
            'categories'  => $this->categoryModel->findAll(),
            'kode_otomatis' => $this->productModel->generateKodeProduk(),
        ]);
    }

    public function store()
    {
        $rules = [
            'id_kategori' => 'required|is_natural_no_zero',
            'kode_produk' => 'required|is_unique[products.kode_produk]',
            'nama_produk' => 'required|min_length[2]',
            'harga_jual'  => 'required|numeric|greater_than[0]',
            'stok'        => 'required|integer|greater_than_equal_to[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $stok = (int) $this->request->getPost('stok');

        $this->productModel->save([
            'id_kategori' => $this->request->getPost('id_kategori'),
            'kode_produk' => $this->request->getPost('kode_produk'),
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga_jual'  => $this->request->getPost('harga_jual'),
            'stok'        => $stok,
            'status'      => $stok > 0 ? 'tersedia' : 'habis',
        ]);

        return redirect()->to(url_to('admin.produk.index'))->with('success', 'Produk baru berhasil disimpan.');
    }

    public function update($id)
    {
        $rules = [
            'id_kategori' => 'required|is_natural_no_zero',
            'kode_produk' => "required|is_unique[products.kode_produk,id_produk,{$id}]",
            'nama_produk' => 'required|min_length[2]',
            'harga_jual'  => 'required|numeric|greater_than[0]',
            'stok'        => 'required|integer|greater_than_equal_to[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $stok = (int) $this->request->getPost('stok');

        $this->productModel->update($id, [
            'id_kategori' => $this->request->getPost('id_kategori'),
            'kode_produk' => $this->request->getPost('kode_produk'),
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga_jual'  => $this->request->getPost('harga_jual'),
            'stok'        => $stok,
            'status'      => $stok > 0 ? 'tersedia' : 'habis',
        ]);

        return redirect()->to(url_to('admin.produk.index'))->with('success', 'Data produk dan stok berhasil diperbarui.');
    }

    public function delete($id)
    {
        try {
            $this->productModel->delete($id);
            return redirect()->to(url_to('admin.produk.index'))->with('success', 'Produk berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to(url_to('admin.produk.index'))->with('error', 'Produk tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi.');
        }
    }
}