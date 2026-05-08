<?php

namespace App\Controllers\Owner;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;

class LaporanController extends BaseController
{
    protected $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
    }

    public function index()
    {
        $inputBulan = $this->request->getGet('bulan') ?? date('Y-m');
        $parts = explode('-', $inputBulan);

        $tahun = $parts[0] ?? date('Y');
        $bulan = $parts[1] ?? date('m');

        $db = \Config\Database::connect();
        $builder = $db->table('tb_transaksi');
        $builder->select('DATE(waktu_masuk) as tanggal, COUNT(*) as jumlah_kendaraan, SUM(IFNULL(biaya_total, 0)) as pendapatan');
        $builder->where('MONTH(waktu_masuk)', $bulan);
        $builder->where('YEAR(waktu_masuk)', $tahun);
        $builder->groupBy('DATE(waktu_masuk)');
        $builder->orderBy('tanggal', 'ASC');

        $rekap = $builder->get()->getResultArray();

        $data = [
            'title' => 'Rekap Transaksi Bulanan',
            'segment' => 'laporan',
            'role' => session()->get('role'),
            'nama' => session()->get('nama'),
            'rekap' => $rekap,
            'bulan_ini' => $bulan,
            'tahun_ini' => $tahun
        ];

        return view('owner/laporan', $data);
    }
}
