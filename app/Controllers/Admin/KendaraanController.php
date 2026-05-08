<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KendaraanModel;

class KendaraanController extends BaseController
{
    protected $kendaraanModel;

    public function __construct()
    {
        $this->kendaraanModel = new KendaraanModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');

        $builder = $this->kendaraanModel;

        if ($keyword) {
            $builder->groupStart()
                ->like('plat_nomor', $keyword)
                ->orLike('jenis_kendaraan', $keyword)
                ->orLike('pemilik', $keyword)
                ->groupEnd();
        }

        $data = [
            'kendaraan' => $builder->paginate(10),
            'pager' => $this->kendaraanModel->pager,
            'keyword' => $keyword,
            'title' => 'Kelola Kendaraan',
            'segment' => 'kendaraan',
            'role' => session()->get('role'),
            'nama' => session()->get('nama')
        ];
        return view('admin/kendaraan/index', $data);
    }

    public function store()
    {
        $plat_nomor = strtoupper($this->request->getPost('plat_nomor'));

        // 1. Cek apakah plat nomor sudah ada
        $existing = $this->kendaraanModel->where('plat_nomor', $plat_nomor)->first();
        if ($existing) {
            return redirect()->back()->withInput()->with('error', "Kendaraan dengan plat nomor $plat_nomor sudah terdaftar.");
        }

        $durasi = $this->request->getPost('durasi_hari') ?? 30;
        $tgl_mulai = date('Y-m-d');
        $tgl_akhir = date('Y-m-d', strtotime("+$durasi days"));

        $this->kendaraanModel->save([
            'plat_nomor' => $plat_nomor,
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'warna' => $this->request->getPost('warna'),
            'pemilik' => $this->request->getPost('pemilik'),
            'tgl_mulai' => $tgl_mulai,
            'tgl_akhir' => $tgl_akhir,
        ]);
        return redirect()->to('/admin/kendaraan')->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function update($id)
    {
        $durasi = $this->request->getPost('durasi_hari') ?? 30;
        $tgl_mulai = date('Y-m-d');
        $tgl_akhir = date('Y-m-d', strtotime("+$durasi days"));

        $this->kendaraanModel->save([
            'id_kendaraan' => $id,
            'plat_nomor' => strtoupper($this->request->getPost('plat_nomor')),
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'warna' => $this->request->getPost('warna'),
            'pemilik' => $this->request->getPost('pemilik'),
            'tgl_mulai' => $tgl_mulai,
            'tgl_akhir' => $tgl_akhir,
        ]);
        return redirect()->to('/admin/kendaraan')->with('success', 'Kendaraan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->kendaraanModel->delete($id);
        return redirect()->to('/admin/kendaraan')->with('success', 'Kendaraan berhasil dihapus.');
    }
}
