<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokumen;
use App\Models\Skkp; // ✅ WAJIB ditambahkan

class DokumenController extends Controller
{
    // Tampilkan semua dokumen
    public function index()
    {
        $dokumen = Dokumen::all();
        return view('home.dokumen.index', compact('dokumen'));
    }

    // Form tambah
    public function create()
    {
        $skkp = Skkp::all(); // ✅ ambil data SKKP
        return view('home.dokumen.create', compact('skkp'));
    }

    // Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama_dokumen' => 'required',
            'file' => 'required|file|max:5120',
            'id_skkp' => 'required' // ✅ wajib pilih SKKP
        ]);

        // upload file
        $file = $request->file('file');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $namaFile);

        Dokumen::create([
            'nama_dokumen' => $request->nama_dokumen,
            'file' => $namaFile,
            'id_skkp' => $request->id_skkp // ✅ simpan relasi
        ]);

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $dokumen = Dokumen::findOrFail($id);
        $skkp = Skkp::all();

        return view('home.dokumen.edit', compact('dokumen', 'skkp'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $dokumen = Dokumen::findOrFail($id);

        $request->validate([
            'nama_dokumen' => 'required',
            'file' => 'nullable|file|max:5120',
            'id_skkp' => 'required' // ✅ wajib
        ]);

        if ($request->hasFile('file')) {

            // hapus file lama
            $path = public_path('uploads/' . $dokumen->file);
            if (file_exists($path)) {
                unlink($path);
            }

            $file = $request->file('file');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $namaFile);

            $dokumen->file = $namaFile;
        }

        $dokumen->nama_dokumen = $request->nama_dokumen;
        $dokumen->id_skkp = $request->id_skkp; // ✅ update relasi
        $dokumen->save();

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil diupdate');
    }

    // Hapus data
    public function destroy($id)
    {
        $dokumen = Dokumen::findOrFail($id);

        $path = public_path('uploads/' . $dokumen->file);
        if (file_exists($path)) {
            unlink($path);
        }

        $dokumen->delete();

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus');
    }
}