<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skkp;

class PencarianDataSkkpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('search');

        $skkp = Skkp::when($keyword, function ($query) use ($keyword) {
            return $query->where('nomor_skkp', 'like', '%' . $keyword . '%')
                         ->orWhere('nama_wajib_pajak', 'like', '%' . $keyword . '%')
                         ->orWhere('tanggal_skkp', 'like', '%' . $keyword . '%');
        })->get();

        return view('home.skkp.pencarian', compact('skkp', 'keyword'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
