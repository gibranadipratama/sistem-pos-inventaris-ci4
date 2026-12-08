<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id_kategori';
    protected $allowedFields = ['nama_kategori'];
    protected $useTimestamps = true;
}