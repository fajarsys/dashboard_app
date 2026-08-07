@extends('layouts.app')

@section('title', isset($material) ? $material->judul : $module->name)

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <div class="breadcrumb">
        <a href="{{ route('paths.index') }}">Learning Paths</a>
        <span class="sep">/</span>
        <a href="{{ route('modules.show', $path) }}">{{ $path->name }}</a>
        <span class="sep">/</span>
        <span class="current">{{ $module->name }}</span>
    </div>

    @if(!isset($material))
        {{-- Belum ada materi --}}
        <div style="text-align: center; padding: 4rem 2rem; color: var(--text-muted);">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📄</div>
            <h1 style="font-size: 1.25rem; color: var(--text-primary); margin-bottom: 0.5rem;">Belum ada materi</h1>
            <p style="margin-bottom: 1.5rem; font-size: 0.875rem;">Tulis materi pertama untuk modul ini, atau tunggu Hermes membuat materinya.</p>
            <a href="{{ route('materials.create', [$path, $module]) }}" class="btn btn-primary">✍️ Tulis Materi</a>
        </div>
    @else
        <div style="display: grid; grid-template-columns: 1fr 240px; gap: 2rem; align-items: start;">
            {{-- Konten Materi --}}
            <article>
                <h1 style="font-size: 1.625rem; font-weight: 700; margin-bottom: 0.5rem;">
                    {{ $material->judul }}
                </h1>
                <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 2rem; display: flex; gap: 1rem;">
                    <span>Dibuat oleh: {{ $material->dibuat_oleh }}</span>
                    <span>{{ $material->created_at->diffForHumans() }}</span>
                </div>

                <div class="prose">
                    {!! $kontenHtml !!}
                </div>
            </article>

            {{-- Sidebar Aksi --}}
            <aside style="position: sticky; top: 80px;">
                <div class="card">
                    <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 1rem;">
                        Evaluasi Praktik
                    </div>

                    @if($material->hasTest())
                        <p style="font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 1.25rem; line-height: 1.5;">
                            Tes sudah tersedia. Kamu bisa mengerjakan atau membuat soal baru.
                        </p>
                        <a href="{{ route('tes.show', $material->testSession) }}" class="btn btn-primary" style="width: 100%; justify-content: center; margin-bottom: 0.75rem;">
                            ▶ Kerjakan Tes
                        </a>
                        <form method="POST" action="{{ route('tes.generate', $material) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline" style="width: 100%; justify-content: center; font-size: 0.8125rem;">
                                ↻ Generate Soal Baru
                            </button>
                        </form>
                    @else
                        <p style="font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 1.25rem; line-height: 1.5;">
                            Setelah membaca materi dan berlatih di Proxmox, klik tombol di bawah untuk mendapatkan studi kasus dari AI evaluator.
                        </p>
                        <form method="POST" action="{{ route('tes.generate', $material) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                                ⚡ Mulai Tes
                            </button>
                        </form>
                    @endif

                    @if($errors->has('ai'))
                        <div class="alert-error" style="margin-top: 1rem;">
                            {{ $errors->first('ai') }}
                        </div>
                    @endif
                </div>

                <div class="card" style="margin-top: 1rem; font-size: 0.8125rem;">
                    <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 0.75rem;">
                        ✎ Kelola Materi
                    </div>
                    <a href="{{ route('materials.create', [$path, $module]) }}"
                       class="btn btn-outline" style="width: 100%; justify-content: center; margin-bottom: 0.5rem; font-size: 0.8125rem;">
                        + Tulis Materi Baru
                    </a>
                    <a href="{{ route('materials.edit', [$path, $module, $material]) }}"
                       class="btn btn-outline" style="width: 100%; justify-content: center; margin-bottom: 0.5rem; font-size: 0.8125rem;">
                        ✎ Edit Materi Ini
                    </a>
                    <form method="POST" action="{{ route('materials.destroy', [$path, $module, $material]) }}"
                          onsubmit="return confirm('Hapus materi ini?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                style="width: 100%; background: transparent; border: 1px solid rgba(248,81,73,0.3); color: #f85149; padding: 0.5rem; border-radius: 8px; cursor: pointer; font-size: 0.8125rem; transition: all 0.2s;"
                                onmouseover="this.style.background='rgba(248,81,73,0.1)'"
                                onmouseout="this.style.background='transparent'">
                            ✕ Hapus Materi
                        </button>
                    </form>
                </div>

                <div class="card" style="margin-top: 1rem; font-size: 0.8125rem; color: var(--text-muted);">
                    <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem;">
                        📡 Lab Server
                    </div>
                    <p style="line-height: 1.5;">Praktikkan konfigurasi di server Proxmox kamu, lalu kembali ke sini untuk evaluasi.</p>
                </div>

                @if($material->testSession && $material->testSession->attempts->isNotEmpty())
                    <div class="card" style="margin-top: 1rem; font-size: 0.8125rem;">
                        <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 0.75rem;">
                            📋 Riwayat Studi Kasus
                        </div>

                        {{-- Soal / Kasus --}}
                        <div style="background: var(--bg-secondary); border: 1px solid var(--border); border-radius: 6px; padding: 0.75rem; margin-bottom: 0.75rem; line-height: 1.5; color: var(--text-muted);">
                            <div style="font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--accent); margin-bottom: 0.375rem;">Soal Terakhir</div>
                            {{ Str::limit($material->testSession->kasus, 200) }}
                        </div>

                        {{-- Daftar Attempt --}}
                        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                            @foreach($material->testSession->attempts as $attempt)
                                <a href="{{ route('tes.result', $attempt) }}"
                                   style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; padding: 0.5rem 0.625rem; background: var(--bg-secondary); border: 1px solid var(--border); border-radius: 6px; text-decoration: none; color: var(--text-primary); transition: all 0.15s;"
                                   onmouseover="this.style.borderColor='#3d444d';this.style.background='#1f2937'"
                                   onmouseout="this.style.borderColor='';this.style.background=''">
                                    <div>
                                        <div style="font-weight: 500; font-size: 0.8125rem;">Percobaan #{{ $loop->iteration }}</div>
                                        <div style="font-size: 0.7rem; color: var(--text-muted);">{{ $attempt->created_at->diffForHumans() }}</div>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <span style="font-weight: 600; font-size: 0.8125rem;">{{ $attempt->skor }}%</span>
                                        @if($attempt->status === 'lulus')
                                            <span class="badge badge-lulus">✓ Lulus</span>
                                        @elseif($attempt->status === 'hampir')
                                            <span class="badge badge-hampir">~ Hampir</span>
                                        @else
                                            <span class="badge badge-gagal">✕ Gagal</span>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    @endif
</div>
@endsection
