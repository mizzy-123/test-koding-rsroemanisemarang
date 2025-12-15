<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use Carbon\Carbon;

class InputPasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("pages.input-pasien");
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        // Validasi input tidak boleh mengandung special character (kecuali spasi dan dash untuk RM)
        $data_pasien = $request->input('data_pasien');

        // Cek special character (kecuali spasi, dash, dan angka/huruf)
        if (preg_match('/[!@#$%^&*()_+=\[\]{};:\'",.<>?\/\\\\|`~]/', $data_pasien)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['data_pasien' => 'Input tidak boleh mengandung karakter khusus seperti !@#$%^&* dll']);
        }

        // Parse data input: RM Nama Tanggal_Lahir
        $parts = preg_split('/\s+/', trim($data_pasien), 3); // Split menjadi 3 bagian

        if (count($parts) < 3) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['data_pasien' => 'Format tidak valid. Gunakan format: RM(No Rekam Medik) Nama Tanggal Lahir']);
        }

        $rm_input = $parts[0];
        $nama_parts = explode(' ', $parts[1] . ' ' . (isset($parts[2]) ? preg_replace('/\s+\d{2}-\d{2}-\d{4}$/', '', $parts[1] . ' ' . $parts[2]) : ''));

        // Ambil tanggal lahir (kata terakhir)
        $last_part = end($parts);
        preg_match('/(\d{2}-\d{2}-\d{4})$/', $last_part, $date_match);

        if (!$date_match) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['data_pasien' => 'Format tanggal lahir tidak valid. Gunakan format: DD-MM-YYYY']);
        }

        $tgl_lahir_input = $date_match[1];

        // Ambil nama (semua kata antara RM dan tanggal lahir)
        $nama_input = trim(str_replace($rm_input, '', str_replace($tgl_lahir_input, '', $data_pasien)));

        // Validasi RM hanya angka (setelah menghapus dash)
        $rm_only_digits = str_replace('-', '', $rm_input);
        if (!ctype_digit($rm_only_digits)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['data_pasien' => 'No Rekam Medik hanya boleh berisi angka']);
        }

        // Validasi Nama hanya huruf alphabet dan spasi
        if (!preg_match('/^[a-zA-Z\s]+$/', $nama_input)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['data_pasien' => 'Nama hanya boleh berisi huruf alphabet']);
        }

        // Normalisasi RM ke format 00-22-32-22 (8 digit dengan dash)
        $rm_normalized = $this->normalizeRM($rm_only_digits);

        // Validasi dan konversi tanggal lahir
        try {
            $tgl_lahir = Carbon::createFromFormat('d-m-Y', $tgl_lahir_input)->format('Y-m-d');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['data_pasien' => 'Format tanggal lahir tidak valid']);
        }

        // Simpan ke database
        try {
            Pasien::create([
                'rm' => $rm_normalized,
                'nama' => $nama_input,
                'tgl_lahir' => $tgl_lahir
            ]);

            return redirect()->back()
                ->with('success', 'Data pasien berhasil disimpan dengan RM: ' . $rm_normalized);
        } catch (\Illuminate\Database\QueryException $e) {
            // Cek jika error adalah duplicate key (unique constraint violation)
            if ($e->getCode() == 23505 || strpos($e->getMessage(), 'unique') !== false) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['data_pasien' => 'No Rekam Medik ' . $rm_normalized . ' sudah terdaftar di sistem. Silakan gunakan nomor lain.']);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['data_pasien' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['data_pasien' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    }

    /**
     * Normalisasi RM ke format 00-22-32-22
     */
    private function normalizeRM($rm_digits)
    {
        // Pad dengan 0 di depan jika kurang dari 8 digit
        $rm_padded = str_pad($rm_digits, 8, '0', STR_PAD_LEFT);

        // Format menjadi 00-22-32-22
        return substr($rm_padded, 0, 2) . '-' . substr($rm_padded, 2, 2) . '-' . substr($rm_padded, 4, 2) . '-' . substr($rm_padded, 6, 2);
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
