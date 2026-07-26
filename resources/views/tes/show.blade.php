@extends('layouts.app')

@section('title', 'Tes — ' . $session->material->judul)

@section('content')
<div class="container" style="max-width: 800px;">
    @php $material = $session->material; $module = $material->module; $path = $module->learningPath; @endphp

    {{-- Breadcrumb --}}
    <div class="breadcrumb">
        <a href="{{ route('paths.index') }}">Learning Paths</a>
        <span class="sep">/</span>
        <a href="{{ route('modules.show', $path) }}">{{ $path->name }}</a>
        <span class="sep">/</span>
        <a href="{{ route('materials.show', [$path, $module]) }}">{{ $module->name }}</a>
        <span class="sep">/</span>
        <span class="current">Tes Evaluasi</span>
    </div>

    <h1 style="font-size: 1.375rem; font-weight: 700; margin-bottom: 1.5rem;">
        ⚡ Studi Kasus Praktik
    </h1>

    {{-- Error AI --}}
    @if($errors->has('ai'))
        <div class="alert-error">{{ $errors->first('ai') }}</div>
    @endif

    {{-- Kartu Studi Kasus --}}
    <div class="card" style="margin-bottom: 1.5rem; border-left: 3px solid #2ea043;">
        <div style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #2ea043; margin-bottom: 0.75rem;">
            📋 Skenario
        </div>
        <p style="font-size: 0.9375rem; line-height: 1.7; color: var(--text-primary);">
            {{ $session->kasus }}
        </p>
    </div>

    {{-- Form Jawaban --}}
    <form method="POST" action="{{ route('tes.submit', $session) }}">
        @csrf
        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-size: 0.8125rem; font-weight: 500; margin-bottom: 0.625rem; color: var(--text-muted);">
                Jawaban kamu — tulis perintah terminal, konfigurasi, atau script:
            </label>
            <textarea
                name="jawaban_user"
                class="terminal-input"
                placeholder="$ # Tulis jawaban di sini..."
                rows="12"
                required
            >{{ old('jawaban_user') }}</textarea>
            @error('jawaban_user')
                <div style="color: #f85149; font-size: 0.8rem; margin-top: 0.375rem;">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 0.9375rem;">
                ✓ Submit Jawaban
            </button>
            <a href="{{ route('materials.show', [$path, $module]) }}" class="btn btn-outline">
                ← Kembali ke Materi
            </a>
        </div>
    </form>

    {{-- Riwayat attempt sebelumnya --}}
    @if($session->latestAttempt)
        <div style="margin-top: 2.5rem; border-top: 1px solid var(--border); padding-top: 1.5rem;">
            <div style="font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 0.75rem;">
                Attempt terakhir:
                <a href="{{ route('tes.result', $session->latestAttempt) }}"
                   style="color: var(--accent-hover); text-decoration: none; margin-left: 0.375rem;">
                    Lihat hasil →
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
