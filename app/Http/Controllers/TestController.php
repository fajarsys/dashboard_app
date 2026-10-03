<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\TestAttempt;
use App\Models\TestSession;
use App\Services\NineRouterService;
use Illuminate\Http\Request;
use RuntimeException;

class TestController extends Controller
{
    public function __construct(private NineRouterService $nineRouter) {}

    /**
     * Generate soal dari 9router dan simpan ke test_sessions.
     */
    public function generate(Material $material)
    {
        try {
            $result = $this->nineRouter->generateTest($material->konten);

            $session = TestSession::updateOrCreate(
                ['material_id' => $material->id],
                [
                    'kasus' => $result['kasus'],
                    'kriteria_kelulusan' => $result['kriteria_kelulusan'],
                    'status' => 'generated',
                ]
            );

            return redirect()->route('tes.show', $session);
        } catch (\Throwable $e) {
            return back()->withErrors(['ai' => 'AI evaluator sedang sibuk: '.$e->getMessage().'. Coba lagi dalam beberapa saat.']);
        }
    }

    /**
     * Tampilkan halaman tes dengan studi kasus.
     */
    public function show(TestSession $session)
    {
        $session->load(['material.module.learningPath', 'latestAttempt']);

        return view('tes.show', compact('session'));
    }

    /**
     * Submit jawaban dan evaluasi via 9router.
     */
    public function submit(Request $request, TestSession $session)
    {
        $request->validate([
            'jawaban_user' => ['required', 'string', 'min:5'],
        ]);

        try {
            $result = $this->nineRouter->evaluateAnswer(
                $session->kasus,
                $session->kriteria_kelulusan,
                $request->input('jawaban_user')
            );

            $skor = (int) ($result['skor'] ?? 0);

            $attempt = TestAttempt::create([
                'test_session_id' => $session->id,
                'jawaban_user' => $request->input('jawaban_user'),
                'skor' => $skor,
                'status' => TestAttempt::resolveStatus($skor),
                'kriteria_hasil' => $result['kriteria_hasil'] ?? [],
                'feedback_kesalahan' => $result['feedback_kesalahan'] ?? '',
                'saran_perbaikan' => $result['saran_perbaikan'] ?? '',
            ]);

            return redirect()->route('tes.result', $attempt);
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->withErrors(['ai' => 'AI evaluator sedang sibuk: '.$e->getMessage().'. Tunggu 5 detik lalu submit lagi.']);
        }
    }

    /**
     * Tampilkan hasil evaluasi.
     */
    public function result(TestAttempt $attempt)
    {
        $attempt->load(['testSession.material.module.learningPath']);

        return view('tes.result', compact('attempt'));
    }
}
