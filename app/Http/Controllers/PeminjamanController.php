<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PeminjamanController extends Controller
{
    public function index()
    {
        $items = Peminjaman::with(['anggota', 'buku'])->latest()->paginate(10);
        return view('peminjaman.index', compact('items'));
    }

    public function create()
    {
        return view('peminjaman.create', [
            'anggota' => Anggota::orderBy('nama')->pluck('nama', 'id'),
            'buku' => Buku::where('stok', '>', 0)->orderBy('judul')->pluck('judul', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggota,id'],
            'buku_id' => ['required', 'exists:buku,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
        ]);

        $buku = Buku::findOrFail($data['buku_id']);
        if ($buku->stok < 1) {
            return back()->withInput()->withErrors(['buku_id' => 'Stok buku ini sedang habis.']);
        }

        DB::transaction(function () use ($data, $buku) {
            $buku->decrement('stok');
            Peminjaman::create($data + ['user_id' => Auth::id(), 'status' => 'dipinjam']);
        });

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $peminjaman->load(['anggota', 'buku']);
        return view('peminjaman.edit', ['item' => $peminjaman]);
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $data = $request->validate([
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:' . $peminjaman->tanggal_pinjam->format('Y-m-d')],
            'status' => ['required', Rule::in(['dipinjam', 'dikembalikan'])],
            'tanggal_kembali' => ['nullable', 'required_if:status,dikembalikan', 'date', 'after_or_equal:' . $peminjaman->tanggal_pinjam->format('Y-m-d')],
        ]);

        $buku = $peminjaman->buku;

        // Dipinjam -> dikembalikan: stok bertambah. Sebaliknya: stok berkurang.
        if ($peminjaman->status === 'dipinjam' && $data['status'] === 'dikembalikan') {
            $buku->increment('stok');
        } elseif ($peminjaman->status === 'dikembalikan' && $data['status'] === 'dipinjam') {
            if ($buku->stok < 1) {
                return back()->withInput()->withErrors(['status' => 'Stok buku habis, tidak bisa mengubah ke dipinjam.']);
            }
            $buku->decrement('stok');
        }

        if ($data['status'] === 'dipinjam') {
            $data['tanggal_kembali'] = null;
        }

        $peminjaman->update($data);
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {
            if ($peminjaman->status === 'dipinjam') {
                $peminjaman->buku->increment('stok');
            }
            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
