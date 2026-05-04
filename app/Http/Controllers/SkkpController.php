<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Skkp;
use App\Models\Penaksir;

class SkkpController extends Controller
{
    // Tampil data
    public function index(Request $request)
    {
        $search = $request->search;
        $skkp = Skkp::with('penaksir')
            ->when($search, function ($query, $search) {
                $query->where('nomor_skkp', 'like', "%$search%")
                      ->orWhere('tanggal_skkp', 'like', "%$search%")
                      ->orWhereHas('penaksir', function ($q) use ($search) {
                          $q->where('nama_penaksir', 'like', "%$search%");
                      });
            })
            ->get();

        return view('home.skkp.index', compact('skkp'));
    }


    public function create()
    {
        $penaksir = Penaksir::all();
        return view('home.skkp.create', compact('penaksir'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nomor_skkp' => 'required',
            'nama_wajib_pajak' => 'required',
            'tanggal_skkp' => 'required|date',
            'id_penaksir' => 'required'
        ]);

        Skkp::create([
            'nomor_skkp' => $request->nomor_skkp,
            'nama_wajib_pajak' => $request->nama_wajib_pajak,
            'tanggal_skkp' => $request->tanggal_skkp,
            'id_penaksir' => $request->id_penaksir
        ]);

        return redirect()->route('skkp.index')->with('success', 'Data berhasil ditambah');
    }


    public function edit(string $id)
    {
        $skkp = Skkp::find($id);
        $penaksir = Penaksir::all();

        return view('home.skkp.edit', compact('skkp', 'penaksir'));
    }


    public function update(Request $request, string $id)
    {
        $request->validate([
            'nomor_skkp' => 'required',
            'nama_wajib_pajak' => 'required',
            'tanggal_skkp' => 'required|date',
            'id_penaksir' => 'required'
        ]);

        $skkp = Skkp::find($id);

        $skkp->update([
            'nomor_skkp' => $request->nomor_skkp,
            'nama_wajib_pajak' => $request->nama_wajib_pajak,
            'tanggal_skkp' => $request->tanggal_skkp,
            'id_penaksir' => $request->id_penaksir
        ]);

        return redirect()->route('skkp.index')->with('success', 'Data berhasil di edit');
    }


    public function destroy(string $id)
    {
        $skkp = Skkp::find($id);
        $skkp->delete();

        return redirect()->route('skkp.index')->with('success', 'Data berhasil di hapus');
    }
}
