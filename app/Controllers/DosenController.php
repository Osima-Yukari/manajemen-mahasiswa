<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Dosen;

class DosenController extends BaseController
{
    public function index()
    {
        $dosen = new Dosen();
        $data['dosen'] = $dosen->findAll();

        return view('dosen/index', $data);
    }

    public function form_tambah()
    {
        return view('dosen/tambah');
    }

    public function tambah()
    {
        session()->setFlashdata('success', 'Data dosen berhasil disimpan!');

        $dosen = new Dosen();

        $dosen->insert([
            'nama' => $this->request->getPost('nama'),
            'nidn' => $this->request->getPost('nidn'),
            'nrp' => $this->request->getPost('nrp'),
            'prodi' => $this->request->getPost('prodi'),
            'no_hp' => $this->request->getPost('no_hp'),
            'email' => $this->request->getPost('email'),
        ]);

        return redirect()->to('/dosen');
    }

    public function edit($id)
    {
        $dosen = new Dosen();
        $data['dsn'] = $dosen->find($id);

        return view('dosen/edit', $data);
    }

    public function update($id)
    {
        session()->setFlashdata('success', 'Data dosen berhasil diupdate!');
        $dosen = new Dosen();

        $dosen->update($id, [
            'nama' => $this->request->getPost('nama'),
            'nidn' => $this->request->getPost('nidn'),
            'nrp' => $this->request->getPost('nrp'),
            'prodi' => $this->request->getPost('prodi'),
            'no_hp' => $this->request->getPost('no_hp'),
            'email' => $this->request->getPost('email'),
        ]);

        return redirect()->to('/dosen');
    }

    public function hapus($id)
    {
        session()->setFlashdata('success', 'Data dosen berhasil dihapus!');
        $dosen = new Dosen();
        $dosen->delete($id);

        return redirect()->to('/dosen');
    }
}