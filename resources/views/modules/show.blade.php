@extends('layouts.app')

@section('title', $path->name)

@push('styles')
<style>
    .layout {
        display: grid;
        grid-template-columns: 1fr 260px;
        gap: 1.5rem;
        align-items: start;
    }

    .module-list { display: flex; flex-direction: column; gap: 0.75rem; }

    .module-item {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 1.125rem 1.25rem;
        text-decoration: none;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        transition: all 0.18s;
        border-left: 3px solid transparent;
    }

    .module-item:hover {
        border-color: var(--border);
        border-left-color: #2ea043;
        background: #1f2937;
        transform: translateX(2px);
    }

    .module-info { flex: 1; min-width: 0; }

    .module-order {
        font-size: 0.7rem;
        color: var(--text-muted);
        font-family: 'JetBrains Mono', monospace;
        margin-bottom: 0.25rem;
    }

    .module-name {
        font-size: 0.9375rem;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }

    .module-desc {
        font-size: 0.8rem;
        color: var(--text-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .module-right {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-shrink: 0;
    }

    .module-arrow { color: var(--text-muted); font-size: 0.875rem; }

    /* Progress panel */
    .progress-panel {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 1.25rem;
        position: sticky;
        top: 80px;
    }

    .progress-title {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 1.25rem;
    }

    .progress-ring-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .progress-ring { transform: rotate(-90deg); }
    .progress-ring-bg { fill: none; stroke: var(--border); stroke-width: 6; }
    .progress-ring-fill {
        fill: none;
        stroke: #2ea043;
        stroke-width: 6;
        stroke-linecap: round;
        transition: stroke-dashoffset 0.6s ease;
    }

    .progress-text { text-align: center; }
    .progress-numbers { font-size: 1.25rem; font-weight: 700; }
    .progress-label { font-size: 0.75rem; color: var(--text-muted); }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: var(--text-muted);
        font-size: 0.875rem;
    }
</style>
@endpush

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <div class="breadcrumb">
        <a href="{{ route('paths.index') }}">Learning Paths</a>
        <span class="sep">/</span>
        <span class="current">{{ $path->name }}</span>
    </div>

    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
        <h1 class="page-title" style="font-size: 1.5rem;">
            {{ $path->icon }} {{ $path->name }}
        </h1>
        <a href="{{ route('modules.create', $path) }}" class="btn btn-primary">+ Tambah Modul</a>
    </div>

    @if($modules->isEmpty())
        <div class="empty-state">Belum ada modul. Klik "+ Tambah Modul" untuk memulai.</div>
    @else
        <div class="layout">
            <div class="module-list">
                @foreach($modules as $module)
                    <div style="position: relative; display: flex; align-items: stretch; gap: 0;">
                        <a href="{{ route('materials.show', [$path, $module]) }}" class="module-item" style="flex: 1; border-radius: 10px 0 0 10px; border-right: none;">
                            <div class="module-info">
                                <div class="module-order">Modul {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="module-name">{{ $module->name }}</div>
                                @if($module->deskripsi)
                                    <div class="module-desc">{{ $module->deskripsi }}</div>
                                @endif
                            </div>
                            <div class="module-right">
                                <div class="module-arrow">›</div>
                            </div>
                        </a>
                        <div style="display: flex; flex-direction: column; border: 1px solid var(--border); border-radius: 0 10px 10px 0; overflow: hidden; border-left: none;">
                            <a href="{{ route('modules.edit', [$path, $module]) }}"
                               style="flex: 1; padding: 0 0.75rem; display: flex; align-items: center; background: var(--bg-card); color: var(--text-muted); text-decoration: none; font-size: 0.75rem; border-bottom: 1px solid var(--border); transition: all 0.15s;"
                               onmouseover="this.style.color='white';this.style.background='#1f2937'"
                               onmouseout="this.style.color='';this.style.background=''">✎</a>
                            <form method="POST" action="{{ route('modules.destroy', [$path, $module]) }}"
                                  onsubmit="return confirm('Hapus modul ini beserta semua materinya?')" style="flex: 1;">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        style="width: 100%; height: 100%; padding: 0 0.75rem; background: var(--bg-card); color: var(--text-muted); border: none; cursor: pointer; font-size: 0.75rem; transition: all 0.15s;"
                                        onmouseover="this.style.color='#f85149';this.style.background='#1f2937'"
                                        onmouseout="this.style.color='';this.style.background=''">✕</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Progress Panel --}}
            <aside class="progress-panel">
                <div class="progress-title">Progress</div>
                @php
                    $total = $modules->count();
                    $completed = $modules->filter(function ($module) {
                        // Modul dianggap selesai jika memiliki materi dengan test attempt berstatus "lulus"
                        return $module->materials->contains(function ($material) {
                            return $material->testSession
                                && $material->testSession->latestAttempt
                                && $material->testSession->latestAttempt->status === 'lulus';
                        });
                    })->count();
                    $circumference = 2 * M_PI * 36;
                    $offset = $total > 0 ? $circumference * (1 - $completed / $total) : $circumference;
                @endphp
                <div class="progress-ring-wrap">
                    <svg class="progress-ring" width="88" height="88" viewBox="0 0 88 88">
                        <circle class="progress-ring-bg" cx="44" cy="44" r="36"/>
                        <circle class="progress-ring-fill"
                            cx="44" cy="44" r="36"
                            stroke-dasharray="{{ $circumference }}"
                            stroke-dashoffset="{{ $offset }}"/>
                    </svg>
                    <div class="progress-text">
                        <div class="progress-numbers">{{ $completed }}/{{ $total }}</div>
                        <div class="progress-label">modul selesai</div>
                    </div>
                </div>
            </aside>
        </div>
    @endif
</div>
@endsection
