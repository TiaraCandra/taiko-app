<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SurveyController extends Controller
{
    private const FALLBACK_WEBHOOK_URL = 'https://webhook.site/8171ba65-3c39-4da5-9b29-b07bf9dc77c0';

    public function create()
    {
        return view('survey.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name'   => 'required|string|max:255',
            'business_sector' => 'required|string|max:255',
            'respondent_name' => 'nullable|string|max:255',
            'respondent_role' => 'nullable|string|max:255',
            'score_ov'        => 'required|integer|between:1,5',
            'score_ldi'       => 'required|integer|between:1,5',
            'score_ins'       => 'required|integer|between:1,5',
            'score_ops'       => 'required|integer|between:1,5',
            'score_weq'       => 'required|integer|between:1,5',
            'score_ect'       => 'required|integer|between:1,5',
        ]);

        $calculated = $this->calculateHealth($validated);
        $inviteToken = $this->resolveInviteToken(Auth::id(), $validated['business_name']);
        $recipientEmail = Auth::user()->email ?? null;

        $survey = Survey::create(array_merge($validated, [
            'user_id'          => Auth::id(),
            'invite_token'     => $inviteToken,
            'respondent_name'  => $validated['respondent_name'] ?: (Auth::user()->name ?? 'Owner / Analis'),
            'respondent_role'  => $validated['respondent_role'] ?: 'Owner / Penilai Utama',
            'total_percentage' => $calculated['percentage'],
            'health_category'  => $calculated['category'],
            'recommendation'   => $calculated['recommendation'],
        ]));

        $this->sendWebhook(
            'SURVEY_CREATED',
            $survey,
            Auth::user() ? Auth::user()->name : 'Guest',
            $recipientEmail
        );

        return redirect()->route('businesses')->with('success', 'Unit usaha baru berhasil disimpan dan link undangan responden sudah siap dibagikan!');
    }

    public function generateAiAdvice(Request $request)
    {
        // Perpanjang batas waktu eksekusi PHP agar tidak mudah terpotong saat demo
        @set_time_limit(120);

        $rawSurveys = Survey::where('user_id', Auth::id())->latest()->get();
        $businesses = self::buildAggregatedBusinesses($rawSurveys);

        $selectedId = $request->input('survey_id');
        $activeBusiness = $selectedId
            ? $businesses->firstWhere('id', (int) $selectedId) ?? $businesses->first()
            : $businesses->first();

        if (!$activeBusiness) {
            return redirect()->back()->with('ai_error', 'Belum ada data usaha untuk dianalisis oleh AI.');
        }

        $apiKey = trim((string) env('GEMINI_API_KEY', ''));
        if ($apiKey === '') {
            return redirect()
                ->route('recommendations', ['survey_id' => $activeBusiness->id])
                ->with('ai_error', 'GEMINI_API_KEY belum dipasang di .env / Railway Variables.');
        }

        $ownerQuestion = trim((string) $request->input('owner_question', ''));
        $questionPart = $ownerQuestion !== ''
            ? "\nPertanyaan tambahan dari Owner: \"{$ownerQuestion}\"\nJawab juga pertanyaan owner tersebut secara spesifik di bagian akhir."
            : '';

        $prompt = <<<PROMPT
Kamu adalah konsultan bisnis UMKM profesional untuk platform TAIKO & U.
Berikan analisis dan saran praktis langsung kepada pemilik usaha (Owner) dalam Bahasa Indonesia yang jelas, empatik, dan mudah dipraktikkan berdasarkan hasil kuesioner kesehatan organisasi berikut:

- Nama Usaha: {$activeBusiness->business_name}
- Sektor Bisnis: {$activeBusiness->business_sector}
- Jumlah Responden Penilai: {$activeBusiness->respondent_count} orang
- Skor Akumulasi Total: {$activeBusiness->total_percentage}% ({$activeBusiness->health_category})
- Rincian Rata-Rata 6 Pilar (skala 1 sampai 5):
  1. Organizational Values (Budaya Kerja): {$activeBusiness->score_ov}/5
  2. Leadership (Kepemimpinan & Keputusan): {$activeBusiness->score_ldi}/5
  3. Infrastructure (Kesiapan Alat & Fasilitas): {$activeBusiness->score_ins}/5
  4. Operational Stability (SOP & Kerapian Alur): {$activeBusiness->score_ops}/5
  5. Work Environment (Iklim Kerja & Retensi): {$activeBusiness->score_weq}/5
  6. Economic Performance (Arus Kas & Margin): {$activeBusiness->score_ect}/5
{$questionPart}

Susun jawabanmu dengan format rapi seperti berikut (jangan gunakan simbol markdown berlebihan seperti ### atau ** terlalu ramai, gunakan poin bernomor yang bersih):
1. RINGKASAN KONDISI USAHA: (2-3 kalimat padat mengenai kekuatan utama dan titik kritis dari skor di atas sesuai sektor {$activeBusiness->business_sector}).
2. 3 SARAN AKSI PRIORITAS UNTUK OWNER MINGGU INI: (Sebutkan 3 langkah konkret dan spesifik untuk bisnis {$activeBusiness->business_sector} guna mendongkrak pilar yang skornya paling rendah).
3. RISIKO JIKA DIABAIKAN: (1-2 kalimat singkat mengenai dampak jangka pendek jika titik kritis tersebut tidak segera ditangani).
PROMPT;

        $aiText = null;
        $lastError = 'Tidak ada respons dari server Gemini.';

        // 1. Coba Google Gemini Interactions API (untuk key AQ.Ab8... / model gemini-3.8-flash)
        try {
            $interactionRes = Http::connectTimeout(15)
                ->timeout(60)
                ->withoutVerifying()
                ->withHeaders([
                    'Content-Type'   => 'application/json',
                    'x-goog-api-key' => $apiKey,
                ])
                ->post('https://generativelanguage.googleapis.com/v1beta/interactions', [
                    'model' => 'gemini-3.8-flash',
                    'input' => $prompt,
                ]);

            if ($interactionRes->successful()) {
                $json = $interactionRes->json();
                $outputs = data_get($json, 'outputs', []);
                if (is_array($outputs)) {
                    foreach ($outputs as $out) {
                        if (!empty($out['text']) && is_string($out['text'])) {
                            $aiText = trim($out['text']);
                            break;
                        }
                    }
                }
                if (!$aiText) {
                    $fallbackText = data_get($json, 'candidates.0.content.parts.0.text');
                    if (is_string($fallbackText) && trim($fallbackText) !== '') {
                        $aiText = trim($fallbackText);
                    }
                }
            } else {
                $apiMsg = data_get($interactionRes->json(), 'error.message');
                $lastError = $apiMsg
                    ? "Interactions Status {$interactionRes->status()}: {$apiMsg}"
                    : "Interactions HTTP {$interactionRes->status()}";
            }
        } catch (\Throwable $e) {
            $lastError = $e->getMessage();
            Log::warning('Gagal memanggil Gemini Interactions API: ' . $lastError);
        }

        // 2. Fallback ke generateContent jika dibutuhkan
        if (!$aiText) {
            foreach (['gemini-2.5-flash', 'gemini-3.8-flash'] as $model) {
                try {
                    $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

                    $response = Http::connectTimeout(15)
                        ->timeout(45)
                        ->withoutVerifying()
                        ->withHeaders(['Content-Type' => 'application/json'])
                        ->post($endpoint, [
                            'contents' => [
                                [
                                    'parts' => [
                                        ['text' => $prompt],
                                    ],
                                ],
                            ],
                        ]);

                    if ($response->successful()) {
                        $candidateText = data_get($response->json(), 'candidates.0.content.parts.0.text');
                        if (is_string($candidateText) && trim($candidateText) !== '') {
                            $aiText = trim($candidateText);
                            break;
                        }
                    } else {
                        $apiMsg = data_get($response->json(), 'error.message');
                        $lastError = $apiMsg
                            ? "Status {$response->status()}: {$apiMsg}"
                            : "HTTP Status {$response->status()}";
                    }
                } catch (\Throwable $e) {
                    $lastError = $e->getMessage();
                    Log::warning("Gagal memanggil Gemini generateContent ({$model}): " . $lastError);
                }
            }
        }

        if (!$aiText) {
            return redirect()
                ->route('recommendations', ['survey_id' => $activeBusiness->id])
                ->with('ai_error', 'Gagal mendapatkan saran AI Gemini (' . $lastError . ').');
        }

        return redirect()
            ->route('recommendations', ['survey_id' => $activeBusiness->id])
            ->with('ai_advice', $aiText)
            ->with('ai_business_id', $activeBusiness->id)
            ->with('ai_question', $ownerQuestion);
    }

    public function sendReportToOwnerEmail(Request $request)
    {
        $owner = Auth::user();
        $ownerEmail = $owner->email ?? null;

        if (!$ownerEmail) {
            return redirect()->back()->with('error', 'Email akun owner belum terdaftar.');
        }

        $rawSurveys = Survey::where('user_id', Auth::id())->latest()->get();
        $businesses = self::buildAggregatedBusinesses($rawSurveys);

        $selectedId = $request->input('survey_id');
        $activeBusiness = $selectedId
            ? $businesses->firstWhere('id', (int) $selectedId) ?? $businesses->first()
            : $businesses->first();

        if (!$activeBusiness) {
            return redirect()->back()->with('error', 'Belum ada data usaha untuk dikirimkan.');
        }

        $url = $this->resolveWebhookUrl();
        if ($url === '') {
            return redirect()->back()->with('error', 'URL webhook belum dikonfigurasi.');
        }

        try {
            $response = Http::timeout(10)->withoutVerifying()->post($url, [
                'event'            => 'SURVEY_REPORT_SENT',
                'actor'            => $owner->name,
                'respondent_name'  => $owner->name,
                'respondent_role'  => 'Owner Terdaftar (' . $activeBusiness->respondent_count . ' Responden)',
                'email'            => $ownerEmail,
                'owner_email'      => $ownerEmail,
                'invite_token'     => $activeBusiness->invite_token,
                'business_name'    => $activeBusiness->business_name,
                'business_sector'  => $activeBusiness->business_sector,
                'respondent_count' => $activeBusiness->respondent_count,
                'health_category'  => $activeBusiness->health_category,
                'total_percentage' => $activeBusiness->total_percentage,
                'recommendation'   => $activeBusiness->recommendation,
                'scores' => [
                    'OV'  => $activeBusiness->score_ov,
                    'LDI' => $activeBusiness->score_ldi,
                    'INS' => $activeBusiness->score_ins,
                    'OPS' => $activeBusiness->score_ops,
                    'WEQ' => $activeBusiness->score_weq,
                    'ECT' => $activeBusiness->score_ect,
                ],
                'submitted_at'     => now()->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
            ]);

            if ($response->failed()) {
                return redirect()
                    ->route('dashboard', ['survey_id' => $activeBusiness->id])
                    ->with('error', 'Webhook merespons gagal (status ' . $response->status() . '). Pastikan tunnel/n8n aktif.');
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim laporan ke email owner: ' . $e->getMessage());

            return redirect()
                ->route('dashboard', ['survey_id' => $activeBusiness->id])
                ->with('error', 'Gagal terhubung ke webhook pengiriman email. Pastikan tunnel & n8n sedang menyala.');
        }

        return redirect()
            ->route('dashboard', ['survey_id' => $activeBusiness->id])
            ->with('success', 'Laporan analisis ' . $activeBusiness->business_name . ' berhasil dikirim ke email terdaftar (' . $ownerEmail . ')!');
    }

    public function showInvite(Request $request, $token)
    {
        $anchorSurvey = Survey::where('invite_token', $token)->latest()->firstOrFail();
        $alreadySubmittedCookie = $request->cookie('taiko_invited_' . $token) === '1';

        return view('survey.invite', [
            'token'                  => $token,
            'businessName'           => $anchorSurvey->business_name,
            'businessSector'         => $anchorSurvey->business_sector,
            'alreadySubmittedCookie' => $alreadySubmittedCookie,
        ]);
    }

    public function storeInvite(Request $request, $token)
    {
        $anchorSurvey = Survey::where('invite_token', $token)->latest()->firstOrFail();

        if ($request->cookie('taiko_invited_' . $token) === '1') {
            return redirect()
                ->route('survey.invite', $token)
                ->with('already_submitted', 'Link undangan ini sudah pernah Anda isi pada perangkat ini (1x pengisian per responden).');
        }

        $validated = $request->validate([
            'respondent_name'  => 'required|string|max:255',
            'respondent_email' => 'nullable|email|max:255',
            'respondent_role'  => 'nullable|string|max:255',
            'score_ov'         => 'required|integer|between:1,5',
            'score_ldi'        => 'required|integer|between:1,5',
            'score_ins'        => 'required|integer|between:1,5',
            'score_ops'        => 'required|integer|between:1,5',
            'score_weq'        => 'required|integer|between:1,5',
            'score_ect'        => 'required|integer|between:1,5',
        ]);

        $duplicate = Survey::where('invite_token', $token)
            ->whereRaw('LOWER(TRIM(respondent_name)) = ?', [mb_strtolower(trim($validated['respondent_name']))])
            ->exists();

        if ($duplicate) {
            return redirect()
                ->route('survey.invite', $token)
                ->with('already_submitted', 'Nama responden "' . $validated['respondent_name'] . '" sudah tercatat mengisi kuesioner untuk undangan ini.');
        }

        $calculated = $this->calculateHealth($validated);

        $survey = Survey::create(array_merge($validated, [
            'user_id'          => $anchorSurvey->user_id,
            'business_name'    => $anchorSurvey->business_name,
            'business_sector'  => $anchorSurvey->business_sector,
            'invite_token'     => $token,
            'respondent_role'  => $validated['respondent_role'] ?: 'Responden Undangan',
            'total_percentage' => $calculated['percentage'],
            'health_category'  => $calculated['category'],
            'recommendation'   => $calculated['recommendation'],
        ]));

        $ownerEmail = optional($anchorSurvey->user)->email;
        $targetEmail = $validated['respondent_email'] ?: $ownerEmail;

        $this->sendWebhook(
            'SURVEY_COMPLETED',
            $survey,
            $validated['respondent_name'],
            $targetEmail,
            $ownerEmail
        );

        $cookie = cookie('taiko_invited_' . $token, '1', 60 * 24 * 365);

        return redirect()
            ->route('survey.invite', $token)
            ->withCookie($cookie)
            ->with('thank_you_modal', 'Terima kasih banyak, ' . $validated['respondent_name'] . '! Penilaian Anda untuk ' . $anchorSurvey->business_name . ' telah tercatat secara valid (1x pengisian).');
    }

    public function edit($id)
    {
        $survey = Survey::where('user_id', Auth::id())->findOrFail($id);
        return view('survey.edit', compact('survey'));
    }

    public function update(Request $request, $id)
    {
        $survey = Survey::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'business_name'   => 'required|string|max:255',
            'business_sector' => 'required|string|max:255',
            'respondent_name' => 'nullable|string|max:255',
            'respondent_role' => 'nullable|string|max:255',
            'score_ov'        => 'required|integer|between:1,5',
            'score_ldi'       => 'required|integer|between:1,5',
            'score_ins'       => 'required|integer|between:1,5',
            'score_ops'       => 'required|integer|between:1,5',
            'score_weq'       => 'required|integer|between:1,5',
            'score_ect'       => 'required|integer|between:1,5',
        ]);

        $calculated = $this->calculateHealth($validated);

        $survey->update(array_merge($validated, [
            'respondent_name'  => $validated['respondent_name'] ?: $survey->respondent_name,
            'respondent_role'  => $validated['respondent_role'] ?: $survey->respondent_role,
            'total_percentage' => $calculated['percentage'],
            'health_category'  => $calculated['category'],
            'recommendation'   => $calculated['recommendation'],
        ]));

        $this->sendWebhook(
            'SURVEY_UPDATED',
            $survey,
            Auth::user() ? Auth::user()->name : 'Guest',
            Auth::user()->email ?? null
        );

        return redirect()->route('businesses')->with('success', 'Data audit ' . $survey->business_name . ' berhasil diperbarui dan disinkronkan ke webhook!');
    }

    public function destroy($id)
    {
        $survey = Survey::where('user_id', Auth::id())->findOrFail($id);
        $name = $survey->business_name;
        $survey->delete();

        return redirect()->route('businesses')->with('success', 'Data usaha ' . $name . ' berhasil dihapus!');
    }

    public static function buildAggregatedBusinesses(Collection $surveys): Collection
    {
        if ($surveys->isEmpty()) {
            return collect();
        }

        return $surveys
            ->groupBy(fn ($item) => mb_strtolower(trim($item->business_name)))
            ->map(function (Collection $group) {
                $latest = $group->sortByDesc('created_at')->first();
                $count = $group->count();

                $avgOv  = round($group->avg('score_ov'), 2);
                $avgLdi = round($group->avg('score_ldi'), 2);
                $avgIns = round($group->avg('score_ins'), 2);
                $avgOps = round($group->avg('score_ops'), 2);
                $avgWeq = round($group->avg('score_weq'), 2);
                $avgEct = round($group->avg('score_ect'), 2);

                $avgSum = $avgOv + $avgLdi + $avgIns + $avgOps + $avgWeq + $avgEct;
                $totalPercentage = round(($avgSum / 30) * 100, 2);

                if ($totalPercentage >= 75) {
                    $category = 'Kategori Sehat Optimal';
                    $recommendation = 'Kondisi organisasi sangat solid dan stabil berdasarkan akumulasi responden. Fokuskan strategi pada ekspansi pasar, inovasi produk, dan pemeliharaan budaya kerja tim.';
                } elseif ($totalPercentage >= 50) {
                    $category = 'Kategori Cukup Sehat';
                    $recommendation = 'Organisasi berjalan cukup baik, namun terdapat faktor operasional atau infrastruktur yang perlu dibenahi agar proses kerja tim lebih efisien.';
                } else {
                    $category = 'Kategori Perlu Perbaikan';
                    $recommendation = 'Dibutuhkan evaluasi internal menyeluruh segera, terutama pada stabilitas operasional, koordinasi kepemimpinan, dan kesehatan arus kas keuangan.';
                }

                $token = $group->pluck('invite_token')->filter()->first() ?: Str::random(24);

                return (object) [
                    'id'               => $latest->id,
                    'business_name'    => $latest->business_name,
                    'business_sector'  => $latest->business_sector ?: 'Sektor Umum',
                    'invite_token'     => $token,
                    'respondent_count' => $count,
                    'respondents'      => $group->sortByDesc('created_at')->values(),
                    'score_ov'         => $avgOv,
                    'score_ldi'        => $avgLdi,
                    'score_ins'        => $avgIns,
                    'score_ops'        => $avgOps,
                    'score_weq'        => $avgWeq,
                    'score_ect'        => $avgEct,
                    'total_percentage' => $totalPercentage,
                    'health_category'  => $category,
                    'recommendation'   => $recommendation,
                    'created_at'       => $latest->created_at,
                ];
            })
            ->sortByDesc('created_at')
            ->values();
    }

    private function resolveInviteToken(?int $userId, string $businessName): string
    {
        $existing = Survey::where('user_id', $userId)
            ->whereRaw('LOWER(TRIM(business_name)) = ?', [mb_strtolower(trim($businessName))])
            ->whereNotNull('invite_token')
            ->value('invite_token');

        return $existing ?: Str::random(24);
    }

    private function resolveWebhookUrl(): string
    {
        $surveyUrl = trim((string) env('WEBHOOK_SURVEY_URL', ''));
        if ($surveyUrl !== '') {
            return $surveyUrl;
        }

        $resetUrl = trim((string) env('WEBHOOK_RESET_PASSWORD_URL', ''));
        if ($resetUrl !== '') {
            return $resetUrl;
        }

        return self::FALLBACK_WEBHOOK_URL;
    }

    private function sendWebhook(
        string $event,
        Survey $survey,
        string $actorName,
        ?string $email,
        ?string $ownerEmail = null
    ): void {
        $url = $this->resolveWebhookUrl();
        if ($url === '') {
            return;
        }

        try {
            Http::timeout(8)->withoutVerifying()->post($url, [
                'event'            => $event,
                'actor'            => $actorName,
                'respondent_name'  => $survey->respondent_name,
                'respondent_role'  => $survey->respondent_role,
                'email'            => $email,
                'owner_email'      => $ownerEmail ?? $email,
                'invite_token'     => $survey->invite_token,
                'business_name'    => $survey->business_name,
                'business_sector'  => $survey->business_sector,
                'health_category'  => $survey->health_category,
                'total_percentage' => $survey->total_percentage,
                'recommendation'   => $survey->recommendation,
                'scores' => [
                    'OV'  => $survey->score_ov,
                    'LDI' => $survey->score_ldi,
                    'INS' => $survey->score_ins,
                    'OPS' => $survey->score_ops,
                    'WEQ' => $survey->score_weq,
                    'ECT' => $survey->score_ect,
                ],
                'submitted_at'     => now()->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
            ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim webhook survei: ' . $e->getMessage());
        }
    }

    private function calculateHealth(array $data): array
    {
        $totalScore = $data['score_ov'] + $data['score_ldi'] + $data['score_ins'] +
                      $data['score_ops'] + $data['score_weq'] + $data['score_ect'];

        $percentage = round(($totalScore / 30) * 100, 2);

        if ($percentage >= 75) {
            $category = 'Kategori Sehat Optimal';
            $recommendation = 'Kondisi organisasi sangat solid dan stabil. Fokuskan strategi pada ekspansi pasar, inovasi produk, dan pemeliharaan budaya kerja tim yang sudah terbangun.';
        } elseif ($percentage >= 50) {
            $category = 'Kategori Cukup Sehat';
            $recommendation = 'Organisasi berjalan cukup baik, namun terdapat faktor operasional atau infrastruktur yang perlu dibenahi agar proses kerja tim lebih efisien.';
        } else {
            $category = 'Kategori Perlu Perbaikan';
            $recommendation = 'Dibutuhkan evaluasi internal menyeluruh segera, terutama pada stabilitas operasional, koordinasi kepemimpinan, dan kesehatan arus kas keuangan.';
        }

        return [
            'percentage'     => $percentage,
            'category'       => $category,
            'recommendation' => $recommendation,
        ];
    }
}