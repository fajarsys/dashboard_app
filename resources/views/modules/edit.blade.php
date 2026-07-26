@extends('layouts.app')

@section('title', 'Edit Modul — ' . $module->name)

@section('content')
<div class="container" style="max-width: 640px;">
    <div class="breadcrumb">
        <a href="{{ route('paths.index') }}">Learning Paths</a>
        <span class="sep">/</span>
        <a href="{{ route('modules.show', $path) }}">{{ $path->name }}</a>
        <span class="sep">/</span>
        <span class="current">Edit {{ $module->name }}</span>
    </div>

    <h1 style="font-size: 1.375rem; font-weight: 700; margin-bottom: 1.5rem;">Edit Modul</h1>

    <form method="POST" action="{{ route('modules.update', [$path, $module]) }}">
        @csrf
        @method('PATCH')
        @include('modules._form', ['module' => $module])
        <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('modules.show', $path) }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
