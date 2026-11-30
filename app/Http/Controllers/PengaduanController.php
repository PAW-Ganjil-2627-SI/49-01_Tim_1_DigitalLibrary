<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduan = Pengaduan::latest()->get();
        return view('pengaduan', compact('pengaduan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
        ]);

        Pengaduan::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'status' => 'Menunggu',
        ]);

        return redirect('/pengaduan')->with('success', 'Pengaduan berhasil dikirim!');
    }
}