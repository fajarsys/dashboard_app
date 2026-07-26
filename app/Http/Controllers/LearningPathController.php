<?php

namespace App\Http\Controllers;

use App\Models\LearningPath;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LearningPathController extends Controller
{
    public function index()
    {
        $paths = LearningPath::orderBy('urutan')->withCount('modules')->get();

        return view('paths.index', compact('paths'));
    }

    public function create()
    {
        return view('paths.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['required', 'string', 'max:10'],
            'warna_aksen' => ['required', 'string', 'max:20'],
            'urutan' => ['required', 'integer', 'min:0'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        LearningPath::create($validated);

        return redirect()->route('paths.index')->with('success', 'Learning Path berhasil dibuat!');
    }

    public function edit(LearningPath $path)
    {
        return view('paths.edit', compact('path'));
    }

    public function update(Request $request, LearningPath $path)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['required', 'string', 'max:10'],
            'warna_aksen' => ['required', 'string', 'max:20'],
            'urutan' => ['required', 'integer', 'min:0'],
        ]);

        $path->update($validated);

        return redirect()->route('paths.index')->with('success', 'Learning Path berhasil diperbarui!');
    }

    public function destroy(LearningPath $path)
    {
        $path->delete();

        return redirect()->route('paths.index')->with('success', 'Learning Path berhasil dihapus.');
    }
}
