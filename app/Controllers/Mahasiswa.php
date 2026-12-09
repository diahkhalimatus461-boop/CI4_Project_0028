<?php

namespace App\Controllers;

class Mahasiswa extends BaseController
{
    public function index()
    {
        $mahasiswa = [
            'nama' => 'Khalimatus Sa’diah',
            'nim' => '25.230.0028',
            'semester' => '3',
            'prodi' => 'Sistem Informasi',
            'kampus' => 'Institut Widya Pratama Pekalongan',
            'email' => 'diahkhalimatus494@gmail.com'
        ];

        return view('layout/main', [
            'title' => 'Profil Mahasiswa',
            'active' => 'profil',
            'mahasiswa' => $mahasiswa,
            'content' => view('pages/profil', [
                'mahasiswa' => $mahasiswa
            ])
        ]);
    }
}
