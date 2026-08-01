<?php

namespace App\Http\Controllers;

use App\Models\LearningPath;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ModuleController extends Controller
{
    public function show(LearningPath $path)
    {
        $modules = $path->modules()
            ->with(['materials.testSession.latestAttempt'])
            ->get();

        return view('modules.show', compact('path', 'modules'));
    }

    public function create(LearningPath $path)
    {
        return view('modules.create', compact('path'));
    }

    public function store(Request $request, LearningPath $path)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'urutan' => ['required', 'integer', 'min:0'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['learning_path_id'] = $path->id;

        Module::create($validated);

        return redirect()->route('modules.show', $path)->with('success', 'Modul berhasil dibuat!');
    }

    public function edit(LearningPath $path, Module $module)
    {
        return view('modules.edit', compact('path', 'module'));
    }

    public function update(Request $request, LearningPath $path, Module $module)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'urutan' => ['required', 'integer', 'min:0'],
        ]);

        $module->update($validated);

        return redirect()->route('modules.show', $path)->with('success', 'Modul berhasil diperbarui!');
    }

    public function destroy(LearningPath $path, Module $module)
    {
        $module->delete();

        return redirect()->route('modules.show', $path)->with('success', 'Modul berhasil dihapus.');
    }
}
