<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $items = Buku::with('kategori')
            ->when($request->q, fn ($query, $q) => $query->where('judul', 'like', "%{$q}%")->orWhere('penulis', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('buku.index', compact('items'));
    }

    public function create()
    {
        return view('buku.create', ['kategori' => Kategori::orderBy('nama')->pluck('nama', 'id')]);
    }

    public function store(Request $request)
    {
        Buku::create($this->validated($request));
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', ['item' => $buku, 'kategori' => Kategori::orderBy('nama')->pluck('nama', 'id')]);
    }

    public function update(Request $request, Buku $buku)
    {
        $buku->update($this->validated($request, $buku));
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->peminjaman()->exists()) {
            return back()->with('error', 'Buku tidak bisa dihapus karena memiliki riwayat peminjaman.');
        }

        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }

    private function validated(Request $request, ?Buku $buku = null): array
    {
        return $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'judul' => ['required', 'string', 'max:200'],
            'penulis' => ['required', 'string', 'max:100'],
            'penerbit' => ['required', 'string', 'max:100'],
            'tahun_terbit' => ['required', 'integer', 'min:1900', 'max:' . now()->year],
            'isbn' => ['required', 'string', 'max:20', Rule::unique('buku', 'isbn')->ignore($buku?->id)],
            'stok' => ['required', 'integer', 'min:0'],
        ]);
    }
}
