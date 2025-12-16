<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    // 1. TAMPILKAN LIST PENGUMUMAN
    public function index()
    {
        $pengumumans = Pengumuman::latest()->get();
        return view('admin.pengumuman.index', compact('pengumumans'));
    }

    // 2. SIMPAN PENGUMUMAN BARU
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'kategori' => 'required',
            'lampiran' => 'nullable|file|mimes:jpeg,png,jpg,mp4,mov,avi|max:10240'
        ]);

        $data = [
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'isi' => $request->isi,
        ];

        // --- DEBUGGING MULAI ---
        // Cek apakah request mendeteksi file
        if ($request->hasFile('lampiran')) {
            
            // Upload file
            $path = $request->file('lampiran')->store('pengumuman', 'public');
            
            // Masukkan path ke array data
            $data['lampiran'] = $path;
            
            // dd($data); 
        } 
        // --- DEBUGGING SELESAI ---

        Pengumuman::create($data);

        return back()->with('success', 'Pengumuman berhasil diterbitkan!');
    }

    // 3. HAPUS PENGUMUMAN
    public function destroy($id)
    {
        Pengumuman::destroy($id);
        return back()->with('success', 'Pengumuman dihapus.');
    }
    
    // 4. (Opsional) UPDATE PENGUMUMAN 
    // Untuk edit, biasanya butuh view terpisah atau modal. 
    // Untuk kesederhanaan di satu halaman, kita skip dulu view khususnya, 
    // tapi logikanya mirip store.
}