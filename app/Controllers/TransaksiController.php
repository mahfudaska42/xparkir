<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\KendaraanModel;
use App\Models\AreaModel;
use App\Models\TarifModel;
use App\Models\TempTransaksiModel;

class TransaksiController extends BaseController
{
    protected $transaksiModel;
    protected $kendaraanModel;
    protected $areaModel;
    protected $tarifModel;
    protected $tempModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->kendaraanModel = new KendaraanModel();
        $this->areaModel = new AreaModel();
        $this->tarifModel = new TarifModel();
        $this->tempModel = new TempTransaksiModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Dashboard Transaksi',
            'segment' => 'transaksi',
            'role' => session()->get('role'),
            'nama' => session()->get('nama'),
            'stats' => [
                'masuk' => $this->transaksiModel->where('status', 'masuk')->countAllResults(),
                'total_hari_ini' => $this->transaksiModel->where('DATE(waktu_masuk)', date('Y-m-d'))->countAllResults(),
            ],
            'tarifs' => $this->tarifModel->findAll()
        ];
        return view('transaksi/checkout', $data);
    }

    public function get_checkout_data()
    {
        $id_parkir = $this->request->getPost('id_parkir');

        $transaksi = $this->transaksiModel
            ->select('tb_transaksi.*, tb_tempTransaksi.foto')
            ->join('tb_tempTransaksi', 'tb_tempTransaksi.id_parkir = tb_transaksi.id_parkir', 'left')
            ->find($id_parkir);

        if (!$transaksi || $transaksi['status'] == 'keluar') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan atau sudah checkout.']);
        }

        $waktu_masuk = new \DateTime($transaksi['waktu_masuk']);
        $waktu_keluar = new \DateTime(); // Now
        $diff = $waktu_masuk->diff($waktu_keluar);

        $durasi_jam = $diff->h + ($diff->days * 24);
        if ($diff->i > 0 || $diff->s > 0)
            $durasi_jam++; // Round up

        return $this->response->setJSON([
            'status' => 'success',
            'data' => [
                'id_parkir' => $transaksi['id_parkir'],
                'waktu_masuk' => date('d/m/Y H:i:s', strtotime($transaksi['waktu_masuk'])),
                'waktu_keluar' => $waktu_keluar->format('d/m/Y H:i:s'),
                'durasi_jam' => $durasi_jam,
                'foto' => $transaksi['foto'] ? base_url($transaksi['foto']) : null,
            ]
        ]);
    }

    public function proses_keluar()
    {
        $id_parkir = $this->request->getPost('id_parkir');
        $id_tarif = $this->request->getPost('id_tarif');
        $plat_nomor = strtoupper($this->request->getPost('plat_nomor'));

        $transaksi = $this->transaksiModel->find($id_parkir);
        if (!$transaksi)
            return $this->response->setJSON(['status' => 'error', 'message' => 'Transaksi tidak valid.']);

        // 1. Cek apakah plat terdaftar & aktif (Member)
        $today = date('Y-m-d');
        $kendaraan = $this->kendaraanModel->where('plat_nomor', $plat_nomor)
            ->where('tgl_mulai <=', $today)
            ->where('tgl_akhir >=', $today)
            ->first();

        $cost = 0;
        $id_kendaraan = null;
        $status_member = 'UMUM';

        if ($kendaraan) {
            $cost = 0; // Gratis untuk member aktif
            $id_kendaraan = $kendaraan['id_kendaraan'];
            $status_member = 'MEMBER AKTIF';
        } else {
            // Cek apakah sebenarnya member tapi expired
            $is_expired = $this->kendaraanModel->where('plat_nomor', $plat_nomor)->first();
            if ($is_expired) {
                $status_member = 'MEMBER EXPIRED (BAYAR UMUM)';
            }

            // Hitung tarif umum
            $tarif = $this->tarifModel->find($id_tarif);
            $waktu_masuk = new \DateTime($transaksi['waktu_masuk']);
            $waktu_keluar = new \DateTime();
            $diff = $waktu_masuk->diff($waktu_keluar);
            $durasi_jam = $diff->h + ($diff->days * 24);
            if ($diff->i > 0 || $diff->s > 0)
                $durasi_jam++;

            $cost = $durasi_jam * $tarif['tarif_per_jam'];
        }

        // 2. Update tb_transaksi
        $this->transaksiModel->update($id_parkir, [
            'id_kendaraan' => $id_kendaraan,
            'id_tarif' => $id_tarif,
            'waktu_keluar' => date('Y-m-d H:i:s'),
            'durasi_jam' => isset($durasi_jam) ? $durasi_jam : $transaksi['durasi_jam'],
            'biaya_total' => $cost,
            'status' => 'keluar'
        ]);

        // 3. Update Area (Kurangi terisi)
        $area = $this->areaModel->find($transaksi['id_area']);
        if ($area) {
            $this->areaModel->update($transaksi['id_area'], ['terisi' => max(0, $area['terisi'] - 1)]);
        }

        // 4. Hapus file fisik & record dari tb_tempTransaksi
        $temp = $this->tempModel->where('id_parkir', $id_parkir)->first();
        if ($temp && $temp['foto']) {
            $filePath = FCPATH . $temp['foto'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        $this->tempModel->where('id_parkir', $id_parkir)->delete();

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Checkout berhasil.',
            'data' => [
                'id_parkir' => $id_parkir,
                'plat_nomor' => $plat_nomor,
                'jenis' => ($kendaraan ? 'MEMBER (' . $kendaraan['jenis_kendaraan'] . ')' : $tarif['jenis_kendaraan']),
                'waktu_masuk' => date('d/m/Y H:i:s', strtotime($transaksi['waktu_masuk'])),
                'waktu_keluar' => date('d/m/Y H:i:s'),
                'durasi' => (isset($durasi_jam) ? $durasi_jam : 0) . ' Jam',
                'biaya' => $cost,
                'area' => ($area ? $area['nama_area'] : '-'),
                'status_member' => $status_member
            ]
        ]);
    }

    public function check_member()
    {
        $plat = $this->request->getPost('plat_nomor');
        $today = date('Y-m-d');

        $kendaraan = $this->kendaraanModel->where('plat_nomor', $plat)->first();

        if ($kendaraan) {
            $is_aktif = ($today >= $kendaraan['tgl_mulai'] && $today <= $kendaraan['tgl_akhir']);
            return $this->response->setJSON([
                'status' => $is_aktif ? 'success' : 'expired',
                'message' => $is_aktif ? 'Member Aktif' : 'Member Expired'
            ]);
        }
        return $this->response->setJSON(['status' => 'error', 'message' => 'Bukan Member']);
    }

    public function masuk()
    {
        $data = [
            'title' => 'Kendaraan Masuk',
            'segment' => 'kendaraan_masuk',
            'role' => session()->get('role'),
            'nama' => session()->get('nama'),
            'areas' => $this->areaModel->findAll(),
            'tarifs' => $this->tarifModel->findAll()
        ];
        return view('transaksi/masuk', $data);
    }

    public function cek_kendaraan()
    {
        $plat = $this->request->getPost('plat_nomor');
        $kendaraan = $this->kendaraanModel->where('plat_nomor', $plat)->first();

        if ($kendaraan) {
            // Check if already in parking
            $existing = $this->transaksiModel->where('id_kendaraan', $kendaraan['id_kendaraan'])
                ->where('status', 'masuk')
                ->first();
            if ($existing) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Kendaraan sudah berada di dalam area parkir.']);
            }

            // Get default tarif based on vehicle type
            $tarif = $this->tarifModel->where('LOWER(jenis_kendaraan)', strtolower($kendaraan['jenis_kendaraan']))->first();

            if (!$tarif) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Tarif untuk jenis kendaraan ini belum diatur.']);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data' => [
                    'id_kendaraan' => $kendaraan['id_kendaraan'],
                    'jenis' => $kendaraan['jenis_kendaraan'],
                    'id_tarif' => $tarif['id_tarif'],
                    'tarif_per_jam' => $tarif['tarif_per_jam']
                ]
            ]);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Kendaraan tidak terdaftar.']);
    }

    public function proses_masuk()
    {
        $foto = $this->request->getPost('foto'); // Base64 photo

        // 1. Find available area automatically
        $area = $this->areaModel->where('terisi < kapasitas')->first();

        if (!$area) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Maaf, seluruh area parkir saat ini sudah penuh.']);
        }

        $id_area = $area['id_area'];

        // 2. Insert tb_transaksi (id_tarif and id_kendaraan are null for now)
        $id_parkir = $this->transaksiModel->insert([
            'id_kendaraan' => null,
            'id_area' => $id_area,
            'id_tarif' => null, // Determined at checkout
            'waktu_masuk' => date('Y-m-d H:i:s'),
            'status' => 'masuk',
            'id_user' => session()->get('id')
        ]);

        if ($id_parkir) {
            // Simpan foto sebagai file fisik
            $image_parts = explode(";base64,", $foto);
            if (count($image_parts) > 1) {
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);

                $fileName = 'parking_' . $id_parkir . '_' . time() . '.' . $image_type;
                $relativePath = 'uploads/parking/' . $fileName;
                file_put_contents(FCPATH . $relativePath, $image_base64);
            } else {
                $relativePath = null;
            }

            // 3. Insert tb_tempTransaksi (Simpan PATH file, bukan base64)
            $this->tempModel->save([
                'id_parkir' => $id_parkir,
                'no_plat' => 'UNKNOWN',
                'foto' => $relativePath,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            // 4. Update area count
            $this->areaModel->update($id_area, ['terisi' => $area['terisi'] + 1]);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Silakan masuk.',
                'data' => [
                    'id_parkir' => (string) $id_parkir,
                    'waktu_masuk' => date('d/m/Y H:i:s'),
                    'area' => $area['nama_area']
                ]
            ]);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memproses transaksi.']);
    }
}
