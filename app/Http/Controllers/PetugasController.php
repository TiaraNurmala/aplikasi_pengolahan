<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petugas;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = Petugas::all();
        return view('home.petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('home.petugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_petugas' => 'required|max:45',
            'username' => 'required|unique:petugas,username',
            'password' => 'required',
            'role' => 'required'
        ]);

        Petugas::create([
            'nama_petugas' => $request->nama_petugas,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'role' => $request->role
        ]);

        return redirect()->route('petugas.index')->with('success', 'Data berhasil ditambah');
    }

    public function edit(string $id)
    {
        $petugas = Petugas::find($id);
        return view('home.petugas.edit', compact('petugas'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_petugas' => 'required|max:45',
            'username' => 'required',
            'role' => 'required'
        ]);

        $petugas = Petugas::find($id);

        $petugas->update([
            'nama_petugas' => $request->nama_petugas,
            'username' => $request->username,
            'role' => $request->role,
            'password' => $request->password ? bcrypt($request->password) : $petugas->password
        ]);

        return redirect()->route('petugas.index')->with('success','Data berhasil di edit');
    }

    public function destroy(string $id)
    {
        $petugas = Petugas::find($id);
        $petugas->delete();

        return redirect()->route('petugas.index')->with('success', 'Data berhasil di hapus');
    }
}