<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penaksir;

class PenaksirController extends Controller
{
    public function index()
    {
        $penaksir = Penaksir::all();
        return view('home.penaksir.index', compact('penaksir'));
    }

    public function create()
    {
        return view('home.penaksir.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penaksir' => 'required|max:45',
            'tanggal_penaksir' => 'required|date'
        ]);

        Penaksir::create([
            'nama_penaksir' => $request->nama_penaksir,
            'tanggal_penaksir' => $request->tanggal_penaksir
        ]);

        return redirect()->route('penaksir.index')->with('success', 'Data berhasil ditambah');
    }

    public function edit(string $id)
    {
        $penaksir = Penaksir::find($id);
        return view('home.penaksir.edit', compact('penaksir'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_penaksir' => 'required|max:45',
            'tanggal_penaksir' => 'required|date'
        ]);

        $penaksir = Penaksir::find($id);

        $penaksir->update([
            'nama_penaksir' => $request->nama_penaksir,
            'tanggal_penaksir' => $request->tanggal_penaksir
        ]);

        return redirect()->route('penaksir.index')->with('success', 'Data berhasil di edit');
    }

    public function destroy(string $id)
    {
        $penaksir = Penaksir::find($id);
        $penaksir->delete();

        return redirect()->route('penaksir.index')->with('success', 'Data berhasil di hapus');
    }
}