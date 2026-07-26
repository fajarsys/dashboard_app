@php $isEdit = isset($module) && $module->exists; @endphp

<style>
    .form-group { margin-bottom: 1.125rem; }
    .form-label { display: block; font-size: 0.8125rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.4rem; }
    .form-input {
        width: 100%; background: var(--bg-secondary); border: 1px solid var(--border);
        border-radius: 8px; color: var(--text-primary); font-family: 'Inter', sans-serif;
        font-size: 0.875rem; padding: 0.625rem 0.875rem; outline: none; transition: border-color 0.2s;
    }
    .form-input:focus { border-color: #2ea043; box-shadow: 0 0 0 3px rgba(46,160,67,0.15); }
    .form-error { color: #f85149; font-size: 0.78rem; margin-top: 0.3rem; }
</style>

<div class="form-group">
    <label class="form-label">Nama Modul *</label>
    <input type="text" name="name" class="form-input"
           value="{{ old('name', $isEdit ? $module->name : '') }}"
           placeholder="cth: Kernel & System Boot" required>
    @error('name') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-input" rows="3"
              placeholder="Deskripsi singkat modul ini...">{{ old('deskripsi', $isEdit ? $module->deskripsi : '') }}</textarea>
    @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label">Urutan Tampil</label>
    <input type="number" name="urutan" class="form-input" style="max-width: 120px;"
           value="{{ old('urutan', $isEdit ? $module->urutan : 0) }}" min="0" required>
    @error('urutan') <div class="form-error">{{ $message }}</div> @enderror
</div>
