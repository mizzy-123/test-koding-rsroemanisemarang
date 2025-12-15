<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;

class PasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pasiens = Pasien::orderBy('created_at', 'desc')->paginate(10);
        return view("pages.pasien", compact('pasiens'));
    }

    /**
     * Get data pasien dalam format JSON
     */
    public function getJson()
    {
        $pasiens = Pasien::all()->map(function ($pasien) {
            return [
                'rm' => $pasien->rm,
                'nama' => $pasien->nama,
                'tgl_lahir' => $pasien->tgl_lahir->format('d-m-Y'),
            ];
        });

        return response()->json($pasiens);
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
