<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index()
    {
        $items = Anggota::latest()->paginate(10);
        return view('anggota.index', compact('items'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        Anggota::create($this->validated($request));
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', ['item' => $anggota]);
    }

    public function update(Request $request, Anggota $anggota)
    {
        $anggota->update($this->validated($request, $anggota));
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        if ($anggota->peminjaman()->exists()) {
            return back()->with('error', 'Anggota tidak bisa dihapus karena memiliki riwayat peminjaman.');
        }

        $anggota->delete();
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }

    private function validated(Request $request, ?Anggota $anggota = null): array
    {
        return $request->validate([
            'nomor_anggota' => ['required', 'string', 'max:20', Rule::unique('anggota', 'nomor_anggota')->ignore($anggota?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('anggota', 'email')->ignore($anggota?->id)],
            'telepon' => ['required', 'regex:/^[0-9+\-\s]{8,15}$/'],
            'alamat' => ['nullable', 'string', 'max:300'],
        ]);
    }
}
