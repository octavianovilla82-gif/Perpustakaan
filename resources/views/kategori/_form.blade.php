<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method) @method($method) @endif
    <x-field name="nama" label="Nama Kategori" :value="$item->nama ?? ''" />
    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" @class(['form-control', 'is-invalid' => $errors->has('deskripsi')])>{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>
        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
</form>
