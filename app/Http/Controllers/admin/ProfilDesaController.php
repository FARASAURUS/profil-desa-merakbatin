<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProfilDesa;

class ProfilDesaController extends Controller
{
    /**
     * Tampilkan data profil desa
     */
    public function index()
    {
        $desa = ProfilDesa::first();

        return view('admin.profil-desa.index', compact('desa'));
    }

    /**
     * Form edit profil desa
     */
    public function edit()
    {
        $desa = ProfilDesa::first();

        return view('admin.profil-desa.edit', compact('desa'));
    }

    /**
     * Update profil desa
     */
    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_desa' => 'required|string|max:255',
            'sejarah'   => 'nullable',
            'visi'      => 'nullable',
            'misi'      => 'nullable',
            'alamat'    => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
            'provinsi'  => 'nullable|string|max:255',
        ]);

        $profil = ProfilDesa::first();

        if ($profil) {
            $profil->update($data);
        } else {
            ProfilDesa::create($data);
        }

        return redirect()
            ->route('admin.profil-desa.index')
            ->with('success', 'Profil desa berhasil disimpan');
    }
}
