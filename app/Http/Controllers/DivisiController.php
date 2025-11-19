<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
    public function index() {
        $divisi = Divisi::paginate(5); // Ambil semua data divisi dengan pagination
        return view('divisi.index', compact('divisi'));
    }

    public function create() {
        return view('divisi.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);
    
        $divisi = new Divisi();
        $divisi->nama = $request->nama;
        $divisi->save();
    
        return redirect()->back()->with('success', 'Divisi berhasil ditambahkan!');
    }
    

    public function edit($id) {
        $divisi = Divisi::findOrFail($id);
        return view('divisi.edit', compact('divisi'));
    }

    public function update(Request $request, $id) {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);
    
        // Temukan divisi berdasarkan ID
        $divisi = Divisi::find($id);
    
        // Perbarui nama divisi
        $divisi->nama = $request->nama;
        $divisi->save();
    
        // Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Divisi berhasil diperbarui.');
    }
    
    
    public function destroy($id) {
        $divisi = Divisi::findOrFail($id);
        $divisi->delete();
        return redirect()->route('divisi.index')->with('success', 'Divisi berhasil dihapus');
    }
}

