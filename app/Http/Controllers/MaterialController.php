<?php

namespace App\Http\Controllers;

use App\Models\LearningPath;
use App\Models\Material;
use App\Models\Module;
use Illuminate\Http\Request;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\MarkdownConverter;

class MaterialController extends Controller
{
    public function show(LearningPath $path, Module $module)
    {
        $material = $module->materials()->with('testSession.attempts')->latest()->first();

        if (! $material) {
            return view('materials.show', compact('path', 'module'));
        }

        $environment = new Environment([
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]);
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new GithubFlavoredMarkdownExtension);

        $converter = new MarkdownConverter($environment);
        $kontenHtml = $converter->convert($material->konten)->getContent();

        return view('materials.show', compact('path', 'module', 'material', 'kontenHtml'));
    }

    public function create(LearningPath $path, Module $module)
    {
        return view('materials.create', compact('path', 'module'));
    }

    /**
     * Simpan materi dari form browser (human).
     */
    public function webStore(Request $request, LearningPath $path, Module $module)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'konten' => ['required', 'string'],
        ]);

        // Hapus duplikat jika ada (agar updateOrCreate tidak bingung)
        if ($module->materials()->count() > 1) {
            $latestId = $module->materials()->latest()->first()->id;
            $module->materials()->where('id', '!=', $latestId)->delete();
        }

        $module->materials()->updateOrCreate(
            [],
            [
                'judul' => $validated['judul'],
                'konten' => $validated['konten'],
                'dibuat_oleh' => $request->has('ai_mode') ? 'hermes' : 'manual',
            ]
        );

        return redirect()->route('materials.show', [$path, $module])
            ->with('success', 'Materi berhasil disimpan!');
    }

    public function edit(LearningPath $path, Module $module, Material $material)
    {
        return view('materials.edit', compact('path', 'module', 'material'));
    }

    public function update(Request $request, LearningPath $path, Module $module, Material $material)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'konten' => ['required', 'string'],
        ]);

        $material->update($validated);

        return redirect()->route('materials.show', [$path, $module])
            ->with('success', 'Materi berhasil diperbarui!');
    }

    public function destroyMaterial(LearningPath $path, Module $module, Material $material)
    {
        $material->delete();

        return redirect()->route('modules.show', $path)
            ->with('success', 'Materi berhasil dihapus.');
    }

    /**
     * Endpoint untuk Hermes menulis materi (akses via Tailscale, tanpa auth).
     * Menggunakan updateOrCreate agar setiap modul hanya punya satu materi aktif.
     * Jika materi sudah ada, isinya akan diperbarui (bukan ditumpuk).
     */
    public function store(Request $request, Module $module)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'konten' => ['required', 'string'],
            'dibuat_oleh' => ['sometimes', 'string', 'max:100'],
        ]);

        // Hapus duplikat jika ada (agar updateOrCreate tidak bingung dengan ID lama)
        if ($module->materials()->count() > 1) {
            $latestId = $module->materials()->latest()->first()->id;
            $module->materials()->where('id', '!=', $latestId)->delete();
        }

        $material = $module->materials()->updateOrCreate(
            [],
            [
                'judul' => $validated['judul'],
                'konten' => $validated['konten'],
                'dibuat_oleh' => $validated['dibuat_oleh'] ?? 'hermes',
            ]
        );

        return response()->json([
            'message' => $material->wasRecentlyCreated ? 'Materi berhasil dibuat.' : 'Materi berhasil diperbarui.',
            'material_id' => $material->id,
            'url' => route('materials.show', [$module->learningPath, $module]),
        ], $material->wasRecentlyCreated ? 201 : 200);
    }
}
