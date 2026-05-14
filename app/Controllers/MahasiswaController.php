<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Mahasiswa;

class MahasiswaController extends BaseController
{
    public function index()
    {

        $mahasiswa = new Mahasiswa();

        $dataMahasiswa = $mahasiswa->findAll();

        return view('mahasiswa/index', ['mahasiswa' => $dataMahasiswa]);
    }

    public function form_tambah() {

    return view('mahasiswa/tambah');

    }

    public function tambah() {
        
        session()->setFlashdata('success', 'Data mahasiswa berhasil disimpan!');
        

        $mahasiswa = new Mahasiswa();
        $mahasiswa->insert([
            'nama' => $this->request->getPost('nama'),
            'nim' => $this->request->getPost('nim'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'prodi' => $this->request->getPost('prodi'),
            'kelas' => $this->request->getPost('kelas'),
            ]);

        return redirect()->to(base_url('/mahasiswa'));
    }

    public function edit($id)
    {
    $mahasiswa = new Mahasiswa();

    $data['mhs'] = $mahasiswa->find($id);

    return view('mahasiswa/edit', $data);
    }

    public function update($id)
    {
    $mahasiswa = new Mahasiswa();

    $mahasiswa->update($id, [
        'nama' => $this->request->getPost('nama'),
        'nim' => $this->request->getPost('nim'),
        'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
        'prodi' => $this->request->getPost('prodi'),
        'kelas' => $this->request->getPost('kelas'),
    ]);

    session()->setFlashdata('success', 'Data mahasiswa berhasil diupdate!');

    return redirect()->to(base_url('/mahasiswa'));
    }

    public function hapus($id)
    {
    $mahasiswa = new Mahasiswa();

    $mahasiswa->delete($id);

    session()->setFlashdata('success', 'Data mahasiswa berhasil dihapus!');

    return redirect()->to(base_url('/mahasiswa'));
    }
}
