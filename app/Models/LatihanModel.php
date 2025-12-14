<?php

namespace App\Models;

use CodeIgniter\Model;

class LatihanModel extends Model
{
    protected $table = 'tbl_mahasiswa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nim', 'nama', 'email', 'jurusan'];
}