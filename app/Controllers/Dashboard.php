<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $role = session()->get('role');
        $nama = session()->get('nama');

        $data = [
            'role' => $role,
            'nama' => $nama,
            'segment' => 'dashboard',
            'title' => 'Dashboard ' . $role
        ];

        switch ($role) {
            case 'Petugas':
                return view('dashboard/petugas', $data);
            case 'Owner':
                return view('dashboard/owner', $data);
            case 'Admin':
                return view('dashboard/admin', $data);
            default:
                return redirect()->to('/login');
        }
    }
}
