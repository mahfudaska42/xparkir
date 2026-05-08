<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LogModel;

class LogController extends BaseController
{
    protected $logModel;

    public function __construct()
    {
        $this->logModel = new LogModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');
        if ($keyword) {
            $this->logModel->like('aktivitas', $keyword);
        }

        $data = [
            'logs' => $this->logModel->orderBy('waktu_aktivitas', 'DESC')->paginate(20),
            'pager' => $this->logModel->pager,
            'keyword' => $keyword,
            'title' => 'Log Aktivitas System',
            'segment' => 'logs',
            'role' => session()->get('role'),
            'nama' => session()->get('nama')
        ];
        return view('admin/logs/index', $data);
    }
}
