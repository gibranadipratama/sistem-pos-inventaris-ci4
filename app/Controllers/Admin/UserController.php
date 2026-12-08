<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Menampilkan Daftar Pengguna
    public function index()
    {
        return view('admin/user/index', [
            'title' => 'Manajemen Akun Pengguna',
            'users' => $this->userModel->orderBy('id_user', 'DESC')->findAll(),
        ]);
    }

    // Menambah Pengguna Baru
    public function store()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'username'     => 'required|alpha_numeric|min_length[4]|max_length[50]|is_unique[users.username]',
            'password'     => 'required|min_length[6]',
            'role'         => 'required|in_list[admin,kasir]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->save([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'password'     => $this->request->getPost('password'),
            'role'         => $this->request->getPost('role'),
        ]);

        return redirect()->to(url_to('admin.user.index'))->with('success', 'Akun pengguna baru berhasil ditambahkan.');
    }

    // Memperbarui Data Pengguna (Password opsional jika tidak ingin diubah)
    public function update($id)
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'username'     => "required|alpha_numeric|min_length[4]|max_length[50]|is_unique[users.username,id_user,{$id}]",
            'role'         => 'required|in_list[admin,kasir]',
        ];

        $passwordBaru = $this->request->getPost('password');
        if (!empty($passwordBaru)) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'role'         => $this->request->getPost('role'),
        ];

        if (!empty($passwordBaru)) {
            $updateData['password'] = $passwordBaru;
        }

        $this->userModel->update($id, $updateData);

        return redirect()->to(url_to('admin.user.index'))->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus Pengguna
    public function delete($id)
    {
        // Cegah admin menghapus akunnya sendiri yang sedang login
        if ((int) $id === (int) session()->get('id_user')) {
            return redirect()->to(url_to('admin.user.index'))->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan login.');
        }

        try {
            $this->userModel->delete($id);
            return redirect()->to(url_to('admin.user.index'))->with('success', 'Akun pengguna berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to(url_to('admin.user.index'))->with('error', 'Akun tidak dapat dihapus karena memiliki riwayat transaksi.');
        }
    }
}