<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Penting untuk membaca file

class MahasiswaController extends Controller
{
    // Tampilkan halaman utama
    public function index() {
        return view('mahasiswa');
    }

    // Ambil data JSON untuk AJAX
public function getData() {
    // Kita cari tahu Laravel lagi ada di folder mana
    $path = storage_path('app/mahasiswa.json');

    if (!file_exists($path)) {
        return response()->json([
            'error' => 'File tidak ditemukan!',
            'lokasi_yang_dicari' => $path
        ], 404);
    }

    $data = file_get_contents($path);
    return response()->json(json_decode($data, true));
}
}
