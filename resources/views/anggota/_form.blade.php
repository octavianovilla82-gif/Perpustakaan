<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method) @method($method) @endif
    <div class="row">
        <div class="col-md-4"><x-field name="nomor_anggota" label="Nomor Anggota" :value="$item->nomor_anggota ?? ''" /></div>
        <div class="col-md-8"><x-field name="nama" label="Nama Lengkap" :value="$item->nama ?? ''" /></div>
    </div>
    <div class="row">
        <div class="col-md-6"><x-field name="email" label="Email" type="email" :value="$item->email ?? ''" /></div>
        <div class="col-md-6"><x-field name="telepon" label="Telepon" :value="$item->telepon ?? ''" /></div>
    </div>
    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea id="alamat" name="alamat" rows="2" @class(['form-control', 'is-invalid' => $errors->has('alamat')])>{{ old('alamat', $item->alamat ?? '') }}</textarea>
        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
</form>
