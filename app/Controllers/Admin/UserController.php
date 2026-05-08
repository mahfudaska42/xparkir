<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');
        if ($keyword) {
            $this->userModel->groupStart()
                ->like('username', $keyword)
                ->orLike('nama_lengkap', $keyword)
                ->orLike('role', $keyword)
                ->groupEnd();
        }

        $data = [
            'users' => $this->userModel->paginate(10),
            'pager' => $this->userModel->pager,
            'keyword' => $keyword,
            'title' => 'Kelola User',
            'segment' => 'users',
            'role' => session()->get('role'),
            'nama' => session()->get('nama')
        ];
        return view('admin/user/index', $data);
    }

    public function store()
    {
        $this->userModel->save([
            'username' => $this->request->getPost('username'),
            'nama_lengkap' => $this->request->getPost('nama'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => strtolower($this->request->getPost('role')),
            'status_aktif' => 1
        ]);
        return redirect()->to('/admin/users')->with('success', 'User berhasil ditambahkan.');
    }

    public function update($id)
    {
        $data = [
            'id_user' => $id,
            'username' => $this->request->getPost('username'),
            'nama_lengkap' => $this->request->getPost('nama'),
            'role' => strtolower($this->request->getPost('role')),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->userModel->save($data);
        return redirect()->to('/admin/users')->with('success', 'User berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'User berhasil dihapus.');
    }
}
