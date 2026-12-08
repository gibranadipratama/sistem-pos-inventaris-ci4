<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Halaman Form Login
    public function index()
    {
        // Jika sudah login, langsung arahkan ke dashboard masing-masing role
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }

        return view('auth/login', [
            'title' => 'Login — POS & Inventaris DKN',
        ]);
    }

    // Proses Verifikasi Login
    public function attemptLogin()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('username', $username)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        // Regenerasi ID session untuk mencegah session fixation
        session()->regenerate();
        session()->set([
            'id_user'      => $user['id_user'],
            'nama_lengkap' => $user['nama_lengkap'],
            'username'     => $user['username'],
            'role'         => $user['role'],
            'isLoggedIn'   => true,
        ]);

        return $this->redirectByRole($user['role'])
            ->with('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '!');
    }

    // Halaman Form Register
    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }

        return view('auth/register', [
            'title' => 'Registrasi Akun — POS & Inventaris DKN',
        ]);
    }

    // Proses Simpan Akun Baru dari Register (Default role: kasir)
    public function attemptRegister()
    {
        $rules = [
            'nama_lengkap'     => 'required|min_length[3]|max_length[100]',
            'username'         => 'required|alpha_numeric|min_length[4]|max_length[50]|is_unique[users.username]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->save([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'password'     => $this->request->getPost('password'), // Otomatis di-hash oleh UserModel
            'role'         => 'kasir',
        ]);

        return redirect()->to(url_to('login'))->with('success', 'Registrasi berhasil! Silakan login menggunakan akun Anda.');
    }

    // Proses Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to(url_to('login'))->with('success', 'Anda telah keluar dari sistem.');
    }

    // Helper Pengalihan Berdasarkan Role
    private function redirectByRole(string $role)
    {
        if ($role === 'admin') {
            return redirect()->to(url_to('admin.dashboard'));
        }

        return redirect()->to(url_to('kasir.transaksi'));
    }
}