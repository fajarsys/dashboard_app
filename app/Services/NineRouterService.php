<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class NineRouterService
{
    private string $endpoint;

    private string $model;

    private string $apiKey;

    private int $passThreshold;

    public function __construct()
    {
        $this->endpoint = rtrim((string) config('services.ninerouter.endpoint'), '/');
        $this->model = (string) config('services.ninerouter.model', 'sandbox-labs');
        $this->apiKey = (string) config('services.ninerouter.api_key');
        $this->passThreshold = (int) config('services.eval.pass_threshold', 75);
    }

    /**
     * Generate studi kasus dan kriteria kelulusan dari konten materi.
     *
     * @return array{ kasus: string, kriteria_kelulusan: array<string> }
     *
     * @throws RuntimeException
     */
    public function generateTest(string $kontenMateri): array
    {
        $systemPrompt = <<<'PROMPT'
Kamu adalah AI evaluator untuk platform pembelajaran DevOps & Sysadmin.
Tugasmu: buat satu studi kasus praktik nyata beserta kriteria kelulusan rahasia berdasarkan materi yang diberikan.

Balas HANYA dengan JSON valid (tanpa markdown, tanpa teks lain) dengan format persis:
{
  "kasus": "Deskripsi skenario praktik yang harus diselesaikan user (2-4 kalimat, spesifik dan realistis)",
  "kriteria_kelulusan": [
    "Kriteria 1 yang harus terpenuhi dalam jawaban user",
    "Kriteria 2 yang harus terpenuhi",
    "Kriteria 3 (minimal 3, maksimal 6 kriteria)"
  ]
}
PROMPT;

        $content = $this->chat($systemPrompt, "Buat studi kasus untuk materi berikut:\n\n{$kontenMateri}");

        $data = json_decode($content, true);

        if (! is_array($data) || ! isset($data['kasus'], $data['kriteria_kelulusan'])) {
            throw new RuntimeException('Response 9router tidak valid saat generate test: ' . $content);
        }

        return $data;
    }

    /**
     * Evaluasi jawaban user berdasarkan kasus dan kriteria kelulusan.
     *
     * @param  array<string>  $kriteria
     * @return array{ skor: int, kriteria_hasil: array<array{kriteria: string, terpenuhi: bool}>, feedback_kesalahan: string, saran_perbaikan: string }
     *
     * @throws RuntimeException
     */
    public function evaluateAnswer(string $kasus, array $kriteria, string $jawabanUser): array
    {
        $systemPrompt = <<<PROMPT
Kamu adalah AI evaluator untuk platform pembelajaran DevOps & Sysadmin.
Threshold lulus: {$this->passThreshold}%.

Evaluasi jawaban user berdasarkan kasus dan kriteria yang diberikan.
Balas HANYA dengan JSON valid (tanpa markdown, tanpa teks lain) dengan format persis:
{
  "skor": <integer 0-100 berdasarkan persentase kriteria terpenuhi>,
  "kriteria_hasil": [
    {"kriteria": "teks kriteria", "terpenuhi": true},
    {"kriteria": "teks kriteria", "terpenuhi": false}
  ],
  "feedback_kesalahan": "Penjelasan detail apa yang salah atau kurang (kosong jika semua benar)",
  "saran_perbaikan": "Langkah konkret yang harus dilakukan user untuk memperbaiki (kosong jika lulus sempurna)"
}
PROMPT;

        $kriteriaTeks = implode("\n", array_map(fn($k, $i) => ($i + 1) . ". {$k}", $kriteria, array_keys($kriteria)));

        $userMessage = <<<MSG
Kasus: {$kasus}

Kriteria kelulusan:
{$kriteriaTeks}

Jawaban user:
{$jawabanUser}
MSG;

        $content = $this->chat($systemPrompt, $userMessage);

        $data = json_decode($content, true);

        if (! is_array($data) || ! isset($data['skor'], $data['kriteria_hasil'])) {
            throw new RuntimeException('Response 9router tidak valid saat evaluasi: ' . $content);
        }

        return $data;
    }

    /**
     * Kirim request chat ke 9router (OpenAI-compatible, non-streaming).
     *
     * @throws ConnectionException|RuntimeException
     */
    private function chat(string $systemPrompt, string $userMessage): string
    {
        Log::debug('[9router] Mengirim request', [
            'endpoint' => "{$this->endpoint}/chat/completions",
            'model' => $this->model,
            'user_message_preview' => mb_substr($userMessage, 0, 200) . '...',
        ]);

        $response = Http::withToken($this->apiKey)
            ->timeout(60)
            ->post("{$this->endpoint}/chat/completions", [
                'model' => $this->model,
                'stream' => false,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userMessage],
                ],
            ]);

        if ($response->failed()) {
            Log::error('[9router] Request gagal', ['status' => $response->status(), 'body' => $response->body()]);
            throw new RuntimeException('9router request gagal: HTTP ' . $response->status());
        }

        $content = $response->json('choices.0.message.content')
            ?? throw new RuntimeException('Response 9router kosong');

        Log::debug('[9router] Response diterima', [
            'model_used' => $response->json('model'),
            'tokens' => $response->json('usage'),
            'content_preview' => mb_substr($content, 0, 300),
        ]);

        return $content;
    }
}
