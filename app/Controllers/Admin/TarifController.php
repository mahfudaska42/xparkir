<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TarifModel;

class TarifController extends BaseController
{
    protected $tarifModel;

    public function __construct()
    {
        $this->tarifModel = new TarifModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');
        if ($keyword) {
            $this->tarifModel->like('jenis_kendaraan', $keyword);
        }

        $data = [
            'tarif' => $this->tarifModel->paginate(10),
            'pager' => $this->tarifModel->pager,
            'keyword' => $keyword,
            'title' => 'Kelola Tarif Parkir',
            'segment' => 'tarif',
            'role' => session()->get('role'),
            'nama' => session()->get('nama')
        ];
        return view('admin/tarif/index', $data);
    }

    public function store()
    {
        $this->tarifModel->save([
            'jenis_kendaraan' => $this->request->getPost('jenis'),
            'tarif_per_jam' => $this->request->getPost('biaya'),
        ]);
        return redirect()->to('/admin/tarif')->with('success', 'Tarif berhasil ditambahkan.');
    }

    public function update($id)
    {
        $this->tarifModel->save([
            'id_tarif' => $id,
            'jenis_kendaraan' => $this->request->getPost('jenis'),
            'tarif_per_jam' => $this->request->getPost('biaya'),
        ]);
        return redirect()->to('/admin/tarif')->with('success', 'Tarif berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->tarifModel->delete($id);
        return redirect()->to('/admin/tarif')->with('success', 'Tarif berhasil dihapus.');
    }
}
