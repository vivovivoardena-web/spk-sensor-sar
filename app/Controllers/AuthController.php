<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/');
        }

        return view('spk/login');
    }

    public function login()
    {
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if ($email === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Email dan password wajib diisi.');
        }

        $builder = $this->db->table('users')
            ->select('users.*')
            ->where('users.email', $email);

        if ($this->db->tableExists('pengguna')) {
            $builder->select('pengguna.nama_lengkap, pengguna.jabatan')
                ->join('pengguna', 'pengguna.id_user = users.id_user', 'left');
        }

        $user = $builder->get()->getRowArray();

        $validPassword = false;
        if ($user && ! empty($user['password'])) {
            $stored = (string) $user['password'];
            if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$argon2')) {
                $validPassword = password_verify($password, $stored);
            } else {
                $validPassword = hash_equals($stored, $password);
            }
        }

        if (! $user || ! $validPassword) {
            return redirect()->back()->withInput()->with('error', 'Email atau password tidak sesuai.');
        }

        $role = strtolower((string) ($user['role'] ?? 'staff'));

        session()->set([
            'is_logged_in' => true,
            'user_id'      => (int) $user['id_user'],
            'email'        => (string) $user['email'],
            'role'         => $role,
            'nama_lengkap' => (string) ($user['nama_lengkap'] ?? $user['email']),
            'jabatan'      => (string) ($user['jabatan'] ?? strtoupper($role)),
        ]);

        return redirect()->to('/')->with('success', 'Selamat datang, ' . session()->get('nama_lengkap') . '.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil keluar.');
    }
}