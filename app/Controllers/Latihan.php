<?php
namespace App\Controllers;

use App\Models\LatihanModel;

class Latihan extends BaseController
{
    protected $latihanModel;
    public function __construct()
    {
        $this->latihanModel = new LatihanModel();
    }

    public function menampilkan_view()
    {
        echo "Daftar Mahasiswa";
        echo "<br><br>";
        $data['mahasiswa'] = $this->latihanModel->findAll();
        return view('halaman_view', $data);
    }
}