<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    // Fungsi ini HARUS ADA untuk menangani Route::get('/tambah')
    public function index()
    {
        return view('mahasiswa_tambah');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas,nim',
        ]);

        Mahasiswa::create($validated); // Lebih bersih & aman

        return redirect('/tambah')->with('pesan', 'Data berhasil disimpan!');
    }
}