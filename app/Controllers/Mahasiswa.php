<?php
namespace App\Controllers;
use App\Models\MahasiswaModel;
class Mahasiswa extends BaseController
{
    protected $mahasiswamodel;
    public function __construct()
    {
        $this->mahasiswamodel = new MahasiswaModel();
    }

    // Menampilkan semua data
    public function index()
    {
        $mahasiswa = $this->mahasiswamodel->findAll();
        $data = [
            "title" => "Data Mahasiswa",
            "mahasiswa" => $mahasiswa
        ];
        echo view("mahasiswa/data_mahasiswa", $data);
    }

    public function tambah()
    {
        $data = [
            "title" => "Tambah Data Mahasiswa"
        ];
        echo view("mahasiswa/form_tambah", $data);
    }

    public function simpan()
    {
    if (!$this->validate([
        'nama' => [
            'rules'  => 'required',
            'errors' => [
                'required' => 'Nama wajib diisi'
            ]
        ],
        'nim' => [
            'rules'  => 'required',
            'errors' => [
                'required' => 'NPM wajib diisi'
            ]
        ],
        'alamat' => [
            'rules'  => 'required',
            'errors' => [
                'required' => 'Alamat wajib diisi'
            ]
        ],
        'no_hp' => [
            'rules'  => 'required',
            'errors' => [
                'required' => 'No HP wajib diisi'
            ]
        ],
    ])) {
        return redirect()->back()
            ->withInput()
            ->with('validation', $this->validator);
    }

    $this->mahasiswamodel->save([
        'nama'   => $this->request->getVar('nama'),
        'nim'    => $this->request->getVar('nim'),
        'alamat' => $this->request->getVar('alamat'),
        'no_hp'  => $this->request->getVar('no_hp'),
    ]);

    return redirect()->to('/mahasiswa')
        ->with('success', 'Data berhasil ditambahkan');
    }


    public function edit($id_mhs)
    {
        $mahasiswa = $this->mahasiswamodel->data_mhs($id_mhs);
        $data = [
            "title" => "Edit Data Mahasiswa",
            "mahasiswa" => $mahasiswa
        ];
        echo view("mahasiswa/form_edit", $data);
    }

   public function update()
   {
    $id_mhs = $this->request->getVar("id");
    $data = [
        "nim"    => $this->request->getVar("nim"),
        "nama"   => $this->request->getVar("nama"),
        "alamat" => $this->request->getVar("alamat"),
        "no_hp"  => $this->request->getVar("no_hp"),
    ];
    $this->mahasiswamodel->update_data($data, $id_mhs);

    return redirect()->to('/mahasiswa')
        ->with('success', 'Data berhasil diperbarui');
    }

    public function delete($id_mhs)
    {
    $this->mahasiswamodel->delete_data($id_mhs);

    return redirect()->to('/mahasiswa')
        ->with('success', 'Data berhasil dihapus');
    }

}