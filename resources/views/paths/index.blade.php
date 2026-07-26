@extends('layouts.app')

@section('title', 'Learning Paths')

@push('styles')
<style>
    .paths-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.25rem;
        margin-top: 1.5rem;
    }

    .path-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1.5rem;
        text-decoration: none;
        color: var(--text-primary);
        display: block;
        transition: all 0.2s;
        position: relative;
        overflow: hidden;
    }

    .path-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: var(--card-accent, #2ea043);
        border-radius: 12px 12px 0 0;
    }

    .path-card:hover {
        border-color: var(--card-accent, #2ea043);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.4);
    }

    .path-card:hover .path-icon {
        transform: scale(1.1);
    }

    .path-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.625rem;
        margin-bottom: 1rem;
        transition: transform 0.2s;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.06);
    }

    .path-name {
        font-size: 1.0625rem;
        font-weight: 600;
        margin-bottom: 0.375rem;
    }

    .path-description {
        font-size: 0.8125rem;
        color: var(--text-muted);
        line-height: 1.5;
        margin-bottom: 1.25rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .path-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .path-module-count {
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .path-arrow {
        opacity: 0;
        transform: translateX(-4px);
        transition: all 0.2s;
        color: var(--card-accent, #2ea043);
    }

    .path-card:hover .path-arrow {
        opacity: 1;
        transform: translateX(0);
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--text-muted);
    }

    .empty-state .empty-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .empty-state h3 {
        font-size: 1.125rem;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        font-size: 0.875rem;
        max-width: 380px;
        margin: 0 auto;
    }

    .page-header {
        margin-bottom: 0.5rem;
    }

    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
    }

    .page-subtitle {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin-top: 0.375rem;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="page-header" style="display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem;">
        <div>
            <h1 class="page-title">Learning Paths</h1>
            <p class="page-subtitle">Pilih jalur pembelajaran untuk memulai praktik DevOps & Sysadmin.</p>
        </div>
        <a href="{{ route('paths.create') }}" class="btn btn-primary" style="flex-shrink: 0;">+ Tambah Path</a>
    </div>

    @if($paths->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📚</div>
            <h3>Belum ada Learning Path</h3>
            <p>Instruksikan Hermes via CLI untuk membuat materi pembelajaran pertama.</p>
        </div>
    @else
        <div class="paths-grid">
            @foreach($paths as $path)
                <div style="position: relative;">
                    <a href="{{ route('modules.show', $path) }}"
                       class="path-card"
                       style="--card-accent: {{ $path->warna_aksen }}">
                        <div class="path-icon">{{ $path->icon }}</div>
                        <div class="path-name">{{ $path->name }}</div>
                        @if($path->description)
                            <div class="path-description">{{ $path->description }}</div>
                        @endif
                        <div class="path-meta">
                            <div class="path-module-count">
                                <svg width="13" height="13" viewBox="0 0 16 16" fill="currentColor">
                                    <path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5zm6 1a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h6z"/>
                                </svg>
                                {{ $path->modules_count }} Modul
                            </div>
                            <span class="path-arrow">→</span>
                        </div>
                    </a>
                    {{-- Edit & Delete overlay --}}
                    <div style="position: absolute; top: 0.75rem; right: 0.75rem; display: flex; gap: 0.375rem;">
                        <a href="{{ route('paths.edit', $path) }}"
                           style="background: rgba(0,0,0,0.5); border: 1px solid var(--border); color: var(--text-muted); width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 0.75rem; transition: all 0.15s; backdrop-filter: blur(4px);"
                           title="Edit" onmouseover="this.style.color='white'" onmouseout="this.style.color=''">✎</a>
                        <form method="POST" action="{{ route('paths.destroy', $path) }}" onsubmit="return confirm('Hapus learning path ini? Semua modul dan materi di dalamnya juga akan terhapus.')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    style="background: rgba(0,0,0,0.5); border: 1px solid var(--border); color: var(--text-muted); width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 0.75rem; transition: all 0.15s; backdrop-filter: blur(4px);"
                                    title="Hapus" onmouseover="this.style.color='#f85149'" onmouseout="this.style.color=''">✕</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
