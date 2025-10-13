<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class UserController extends Controller
{
    // Menampilkan daftar user
    public function index()
    {
        $users = ['Ria', 'Lie', 'Jon'];

        // Kirim data users ke view
        return view('admin.users.index', compact('users'));
    }

    // Menampilkan detail user berdasarkan ID
    public function show($id)
    {
        $users = ['Ria', 'Lie', 'Jon'];

        // Cek apakah ID ada di array
        if (!isset($users[$id])) {
            $user = "User tidak ditemukan";
        } else {
            $user = $users[$id];
        }

        // Kirim 1 user ke view
        return view('admin.users.show', compact('user'));
    }
}
