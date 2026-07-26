@extends('layouts.app')

@section('title', 'Tulis Materi — ' . $module->name)

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/theme/dracula.min.css">
<style>
    .editor-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .editor-panel, .preview-panel { display: flex; flex-direction: column; }
    .panel-label { font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); margin-bottom: 0.5rem; }
    .CodeMirror {
        height: 520px; border-radius: 8px; border: 1px solid var(--border);
        font-family: 'JetBrains Mono', monospace; font-size: 0.8125rem; line-height: 1.6;
    }
    .CodeMirror:focus-within { border-color: #2ea043; box-shadow: 0 0 0 3px rgba(46,160,67,0.15); }
    .preview-box {
        height: 520px; overflow-y: auto; background: var(--bg-card);
        border: 1px solid var(--border); border-radius: 8px; padding: 1.25rem;
    }
    .form-input {
        width: 100%; background: var(--bg-secondary); border: 1px solid var(--border);
        border-radius: 8px; color: var(--text-primary); font-family: 'Inter', sans-serif;
        font-size: 0.875rem; padding: 0.625rem 0.875rem; outline: none; transition: border-color 0.2s;
    }
    .form-input:focus { border-color: #2ea043; box-shadow: 0 0 0 3px rgba(46,160,67,0.15); }
    .form-error { color: #f85149; font-size: 0.78rem; margin-top: 0.3rem; }
    @media (max-width: 800px) { .editor-layout { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="container" style="max-width: 1200px;">
    <div class="breadcrumb">
        <a href="{{ route('paths.index') }}">Learning Paths</a>
        <span class="sep">/</span>
        <a href="{{ route('modules.show', $path) }}">{{ $path->name }}</a>
        <span class="sep">/</span>
        <a href="{{ route('materials.show', [$path, $module]) }}">{{ $module->name }}</a>
        <span class="sep">/</span>
        <span class="current">Tulis Materi</span>
    </div>

    <h1 style="font-size: 1.375rem; font-weight: 700; margin-bottom: 1.25rem;">✍️ Tulis Materi Baru</h1>

    <form method="POST" action="{{ route('materials.webStore', [$path, $module]) }}" id="material-form">
        @csrf

        <div style="margin-bottom: 1rem;">
            <input type="text" name="judul" class="form-input"
                   value="{{ old('judul') }}"
                   placeholder="Judul materi, cth: Pengenalan Linux Kernel" required>
            @error('judul') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="editor-layout" style="margin-bottom: 1.25rem;">
            <div class="editor-panel">
                <div class="panel-label">✏️ Editor Markdown</div>
                <textarea id="md-editor" name="konten" style="display:none;">{{ old('konten') }}</textarea>
            </div>
            <div class="preview-panel">
                <div class="panel-label">👁️ Preview</div>
                <div class="preview-box prose" id="md-preview">
                    <span style="color: var(--text-muted); font-size: 0.875rem;">Preview akan muncul saat kamu mulai menulis...</span>
                </div>
            </div>
        </div>
        @error('konten') <div class="form-error" style="margin-bottom: 1rem;">{{ $message }}</div> @enderror

        <div style="display: flex; gap: 0.75rem;">
            <button type="submit" class="btn btn-primary">💾 Simpan Materi</button>
            <a href="{{ route('materials.show', [$path, $module]) }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/markdown/markdown.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<script>
const editor = CodeMirror.fromTextArea(document.getElementById('md-editor'), {
    mode: 'markdown',
    theme: 'dracula',
    lineNumbers: true,
    lineWrapping: true,
    autofocus: true,
});

const preview = document.getElementById('md-preview');

function updatePreview() {
    const md = editor.getValue();
    preview.innerHTML = md.trim() ? marked.parse(md) : '<span style="color: var(--text-muted); font-size: 0.875rem;">Preview akan muncul saat kamu mulai menulis...</span>';
    // Re-highlight code blocks
    preview.querySelectorAll('pre code').forEach(el => hljs.highlightElement(el));
}

editor.on('change', updatePreview);

// Sync textarea sebelum submit
document.getElementById('material-form').addEventListener('submit', () => {
    editor.save();
});
</script>
@endpush
