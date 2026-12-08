<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Seed Users
        $this->db->table('users')->insertBatch([
            [
                'nama_lengkap' => 'Owner Kedai DKN',
                'username'     => 'admin',
                'password'     => password_hash('admin123', PASSWORD_DEFAULT),
                'role'         => 'admin',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'nama_lengkap' => 'Kasir Shift Pagi',
                'username'     => 'kasir',
                'password'     => password_hash('kasir123', PASSWORD_DEFAULT),
                'role'         => 'kasir',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ]);

        // 2. Seed Categories
        $this->db->table('categories')->insertBatch([
            ['nama_kategori' => 'Coffee Based', 'created_at' => $now, 'updated_at' => $now],
            ['nama_kategori' => 'Non-Coffee', 'created_at' => $now, 'updated_at' => $now],
            ['nama_kategori' => 'Snack & Makanan', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 3. Seed Products
        $this->db->table('products')->insertBatch([
            [
                'id_kategori' => 1,
                'kode_produk' => 'PRD-001',
                'nama_produk' => 'Kopi Susu Gula Aren DKN',
                'harga_jual'  => 18000,
                'stok'        => 50,
                'status'      => 'tersedia',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id_kategori' => 1,
                'kode_produk' => 'PRD-002',
                'nama_produk' => 'Americano Iced',
                'harga_jual'  => 15000,
                'stok'        => 40,
                'status'      => 'tersedia',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id_kategori' => 2,
                'kode_produk' => 'PRD-003',
                'nama_produk' => 'Matcha Latte',
                'harga_jual'  => 20000,
                'stok'        => 30,
                'status'      => 'tersedia',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id_kategori' => 3,
                'kode_produk' => 'PRD-004',
                'nama_produk' => 'Kentang Goreng Original',
                'harga_jual'  => 14000,
                'stok'        => 25,
                'status'      => 'tersedia',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);
    }
}