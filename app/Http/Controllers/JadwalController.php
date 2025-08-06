<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; 
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    // Tampilkan semua jadwal
    public function index()
    {
        $jadwal = Jadwal::all();
        return view('jadwal.index', compact('jadwal'));
    }
    
    public function create()
    {
        return view('jadwal.create');
    }


    // Simpan jadwal baru
    public function store(Request $request)
    {
        $request->validate([
            'pelajaran' => 'required',
            'nama_guru' => 'required',
            'kelas' => 'required',
            'hari' => 'required',
            'jam_awal' => 'required',
            'jam_akhir' => 'required',
        ]);

        Jadwal::create($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        return view('jadwal.edit', compact('jadwal'));
    }

    // Update data jadwal
    public function update(Request $request, $id)
    {
        $request->validate([
            'pelajaran' => 'required',
            'nama_guru' => 'required',
            'kelas' => 'required',
            'hari' => 'required',
            'jam_awal' => 'required',
            'jam_akhir' => 'required',
        ]);

        $jadwal = Jadwal::findOrFail($id);
        $jadwal->update($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    // Hapus jadwal
    public function destroy($id)
    {
        Jadwal::findOrFail($id)->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    // Fungsi tidak digunakan
    // public function create() {}
    public function show($id) {}
}
