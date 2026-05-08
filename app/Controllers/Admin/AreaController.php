<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AreaModel;

class AreaController extends BaseController
{
    protected $areaModel;

    public function __construct()
    {
        $this->areaModel = new AreaModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');
        if ($keyword) {
            $this->areaModel->like('nama_area', $keyword);
        }

        $data = [
            'area' => $this->areaModel->paginate(10),
            'pager' => $this->areaModel->pager,
            'keyword' => $keyword,
            'title' => 'Kelola Area Parkir',
            'segment' => 'area',
            'role' => session()->get('role'),
            'nama' => session()->get('nama')
        ];
        return view('admin/area/index', $data);
    }

    public function store()
    {
        $this->areaModel->save([
            'nama_area' => $this->request->getPost('nama_area'),
            'kapasitas' => $this->request->getPost('kapasitas'),
            'terisi' => 0
        ]);
        return redirect()->to('/admin/area')->with('success', 'Area berhasil ditambahkan.');
    }

    public function update($id)
    {
        $this->areaModel->save([
            'id_area' => $id,
            'nama_area' => $this->request->getPost('nama_area'),
            'kapasitas' => $this->request->getPost('kapasitas'),
        ]);
        return redirect()->to('/admin/area')->with('success', 'Area berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->areaModel->delete($id);
        return redirect()->to('/admin/area')->with('success', 'Area berhasil dihapus.');
    }
}
