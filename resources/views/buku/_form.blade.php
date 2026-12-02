<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method) @method($method) @endif
    <x-select name="kategori_id" label="Kategori" :options="$kategori" :selected="$item->kategori_id ?? null" />
    <x-field name="judul" label="Judul" :value="$item->judul ?? ''" />
    <div class="row">
        <div class="col-md-6"><x-field name="penulis" label="Penulis" :value="$item->penulis ?? ''" /></div>
        <div class="col-md-6"><x-field name="penerbit" label="Penerbit" :value="$item->penerbit ?? ''" /></div>
    </div>
    <div class="row">
        <div class="col-md-4"><x-field name="tahun_terbit" label="Tahun Terbit" type="number" :value="$item->tahun_terbit ?? ''" /></div>
        <div class="col-md-5"><x-field name="isbn" label="ISBN" :value="$item->isbn ?? ''" /></div>
        <div class="col-md-3"><x-field name="stok" label="Stok" type="number" min="0" :value="$item->stok ?? 0" /></div>
    </div>
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
</form>
