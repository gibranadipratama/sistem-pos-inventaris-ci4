<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        return view('admin/kategori/index', [
            'title'      => 'Manajemen Kategori Produk',
            'categories' => $this->categoryModel->orderBy('id_kategori', 'DESC')->findAll(),
        ]);
    }

    public function store()
    {
        if (!$this->validate(['nama_kategori' => 'required|min_length[2]|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->save([
            'nama_kategori' => $this->request->getPost('nama_kategori'),
        ]);

        return redirect()->to(url_to('admin.kategori.index'))->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!$this->validate(['nama_kategori' => 'required|min_length[2]|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
        ]);

        return redirect()->to(url_to('admin.kategori.index'))->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        try {
            $this->categoryModel->delete($id);
            return redirect()->to(url_to('admin.kategori.index'))->with('success', 'Kategori berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to(url_to('admin.kategori.index'))->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');
        }
    }
}