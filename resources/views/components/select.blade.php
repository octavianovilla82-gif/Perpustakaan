@props(['name', 'label', 'options' => [], 'selected' => null])
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->class(['form-select', 'is-invalid' => $errors->has($name)]) }}>
        <option value="">-- Pilih --</option>
        @foreach ($options as $key => $text)
            <option value="{{ $key }}" @selected(old($name, $selected) == $key)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
