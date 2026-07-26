@php $isEdit = isset($path) && $path->exists; @endphp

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
    .color-preview {
        width: 32px; height: 32px; border-radius: 6px; border: 1px solid var(--border);
        flex-shrink: 0; transition: background 0.2s;
    }
    .icon-grid {
        display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.5rem;
    }
    .icon-btn {
        width: 40px; height: 40px; border-radius: 8px; border: 1px solid var(--border);
        background: var(--bg-secondary); cursor: pointer; font-size: 1.25rem;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.15s;
    }
    .icon-btn:hover, .icon-btn.active { border-color: #2ea043; background: rgba(46,160,67,0.1); }
</style>

<div class="form-group">
    <label class="form-label">Nama Learning Path *</label>
    <input type="text" name="name" class="form-input"
           value="{{ old('name', $isEdit ? $path->name : '') }}"
           placeholder="cth: Linux Fundamentals" required>
    @error('name') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-input" rows="3"
              placeholder="Deskripsi singkat learning path ini...">{{ old('description', $isEdit ? $path->description : '') }}</textarea>
    @error('description') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label">Icon (emoji)</label>
    <div class="icon-grid">
        @foreach(['🐧', '🐳', '🔒', '🌐', '⚡', '🛡️', '📦', '🔧', '🖥️', '🚀', '🗄️', '☁️'] as $emoji)
            <button type="button" class="icon-btn {{ old('icon', $isEdit ? $path->icon : '') === $emoji ? 'active' : '' }}"
                    onclick="selectIcon('{{ $emoji }}')">{{ $emoji }}</button>
        @endforeach
    </div>
    <input type="hidden" name="icon" id="icon-input" value="{{ old('icon', $isEdit ? $path->icon : '🐧') }}" required>
    @error('icon') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label">Warna Aksen</label>
    <div style="display: flex; gap: 0.75rem; align-items: center;">
        <input type="color" id="color-picker" value="{{ old('warna_aksen', $isEdit ? $path->warna_aksen : '#22d3ee') }}"
               style="width: 40px; height: 36px; border: none; background: none; cursor: pointer; padding: 0;">
        <input type="text" name="warna_aksen" id="color-text" class="form-input" style="max-width: 160px;"
               value="{{ old('warna_aksen', $isEdit ? $path->warna_aksen : '#22d3ee') }}"
               placeholder="#22d3ee" required>
        <div class="color-preview" id="color-preview"
             style="background: {{ old('warna_aksen', $isEdit ? $path->warna_aksen : '#22d3ee') }}"></div>
    </div>
    <div style="display: flex; flex-wrap: wrap; gap: 0.4rem; margin-top: 0.625rem;">
        @foreach(['#a855f7','#22d3ee','#2ea043','#f97316','#ef4444','#3b82f6','#ec4899','#eab308'] as $color)
            <div onclick="setColor('{{ $color }}')"
                 style="width: 24px; height: 24px; border-radius: 50%; background: {{ $color }}; cursor: pointer; border: 2px solid transparent; transition: border-color 0.15s;"
                 onmouseover="this.style.borderColor='white'" onmouseout="this.style.borderColor='transparent'">
            </div>
        @endforeach
    </div>
    @error('warna_aksen') <div class="form-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label">Urutan Tampil</label>
    <input type="number" name="urutan" class="form-input" style="max-width: 120px;"
           value="{{ old('urutan', $isEdit ? $path->urutan : 0) }}" min="0" required>
    @error('urutan') <div class="form-error">{{ $message }}</div> @enderror
</div>

<script>
function selectIcon(emoji) {
    document.getElementById('icon-input').value = emoji;
    document.querySelectorAll('.icon-btn').forEach(b => b.classList.remove('active'));
    event.target.closest('.icon-btn').classList.add('active');
}
function setColor(hex) {
    document.getElementById('color-text').value = hex;
    document.getElementById('color-picker').value = hex;
    document.getElementById('color-preview').style.background = hex;
}
document.getElementById('color-picker').addEventListener('input', function() {
    document.getElementById('color-text').value = this.value;
    document.getElementById('color-preview').style.background = this.value;
});
document.getElementById('color-text').addEventListener('input', function() {
    if (/^#[0-9a-fA-F]{6}$/.test(this.value)) {
        document.getElementById('color-picker').value = this.value;
        document.getElementById('color-preview').style.background = this.value;
    }
});
</script>
