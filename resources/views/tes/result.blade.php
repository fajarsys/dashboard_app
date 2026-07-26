@extends('layouts.app')

@section('title', 'Hasil Evaluasi')

@push('styles')
<style>
    .result-header {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        padding: 1.75rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        border: 1px solid;
    }

    .result-header.lulus {
        background: rgba(46,160,67,0.08);
        border-color: rgba(46,160,67,0.3);
    }

    .result-header.hampir {
        background: rgba(210,153,34,0.08);
        border-color: rgba(210,153,34,0.3);
    }

    .result-header.gagal {
        background: rgba(248,81,73,0.08);
        border-color: rgba(248,81,73,0.3);
    }

    .score-circle {
        width: 80px; height: 80px;
        border-radius: 50%;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        flex-shrink: 0;
        border: 3px solid;
        font-weight: 700;
    }

    .score-circle.lulus { border-color: #3fb950; color: #3fb950; }
    .score-circle.hampir { border-color: #d2a520; color: #d2a520; }
    .score-circle.gagal { border-color: #f85149; color: #f85149; }

    .score-number { font-size: 1.625rem; line-height: 1; }
    .score-pct { font-size: 0.7rem; opacity: 0.7; }

    .result-info h2 { font-size: 1.25rem; font-weight: 700; margin-bottom: 0.25rem; }
    .result-info p { font-size: 0.875rem; color: var(--text-muted); }

    /* Criteria breakdown */
    .criteria-list { display: flex; flex-direction: column; gap: 0.5rem; }

    .criteria-item {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        border: 1px solid;
    }

    .criteria-item.ok {
        background: rgba(46,160,67,0.06);
        border-color: rgba(46,160,67,0.2);
    }

    .criteria-item.fail {
        background: rgba(248,81,73,0.06);
        border-color: rgba(248,81,73,0.2);
    }

    .criteria-icon { font-size: 1rem; flex-shrink: 0; margin-top: 0.05rem; }

    .section-title {
        font-size: 0.8125rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-muted);
        margin-bottom: 0.875rem;
    }
</style>
@endpush

@section('content')
<div class="container" style="max-width: 780px;">
    @php
        $session = $attempt->testSession;
        $material = $session->material;
        $module = $material->module;
        $path = $module->learningPath;
        $status = $attempt->status;
        $statusLabel = ['lulus' => 'Lulus! 🎉', 'hampir' => 'Hampir Lulus', 'gagal' => 'Belum Lulus'];
        $statusSub = [
            'lulus' => 'Semua atau sebagian besar kriteria terpenuhi.',
            'hampir' => 'Lebih dari setengah kriteria terpenuhi. Perbaiki yang kurang.',
            'gagal' => 'Kurang dari setengah kriteria terpenuhi. Pelajari ulang dan coba lagi.'
        ];
    @endphp

    {{-- Breadcrumb --}}
    <div class="breadcrumb">
        <a href="{{ route('paths.index') }}">Learning Paths</a>
        <span class="sep">/</span>
        <a href="{{ route('modules.show', $path) }}">{{ $path->name }}</a>
        <span class="sep">/</span>
        <a href="{{ route('materials.show', [$path, $module]) }}">{{ $module->name }}</a>
        <span class="sep">/</span>
        <span class="current">Hasil Evaluasi</span>
    </div>

    {{-- Result Header --}}
    <div class="result-header {{ $status }}">
        <div class="score-circle {{ $status }}">
            <span class="score-number">{{ $attempt->skor }}</span>
            <span class="score-pct">/ 100</span>
        </div>
        <div class="result-info">
            <h2>{{ $statusLabel[$status] }}</h2>
            <p>{{ $statusSub[$status] }}</p>
        </div>
    </div>

    {{-- Criteria Breakdown --}}
    <div style="margin-bottom: 1.5rem;">
        <div class="section-title">Breakdown Kriteria</div>
        <div class="criteria-list">
            @foreach($attempt->kriteria_hasil as $item)
                <div class="criteria-item {{ $item['terpenuhi'] ? 'ok' : 'fail' }}">
                    <span class="criteria-icon">{{ $item['terpenuhi'] ? '✅' : '❌' }}</span>
                    <span>{{ $item['kriteria'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Feedback --}}
    @if($attempt->feedback_kesalahan)
        <div class="card" style="margin-bottom: 1rem; border-left: 3px solid #f85149;">
            <div class="section-title">📝 Feedback</div>
            <p style="font-size: 0.9rem; line-height: 1.7; color: var(--text-primary);">
                {{ $attempt->feedback_kesalahan }}
            </p>
        </div>
    @endif

    @if($attempt->saran_perbaikan)
        <div class="card" style="margin-bottom: 1.5rem; border-left: 3px solid #d2a520;">
            <div class="section-title">💡 Saran Perbaikan</div>
            <p style="font-size: 0.9rem; line-height: 1.7; color: var(--text-primary);">
                {{ $attempt->saran_perbaikan }}
            </p>
        </div>
    @endif

    {{-- Actions --}}
    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="{{ route('tes.show', $session) }}" class="btn btn-primary">
            ↻ Coba Lagi
        </a>
        <a href="{{ route('materials.show', [$path, $module]) }}" class="btn btn-outline">
            ← Kembali ke Materi
        </a>
        <a href="{{ route('modules.show', $path) }}" class="btn btn-outline">
            📚 Semua Modul
        </a>
    </div>
</div>
@endsection
