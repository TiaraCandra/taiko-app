<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SurveyController extends Controller
{
    private const WEBHOOK_URL = 'https://webhook.site/8171ba65-3c39-4da5-9b29-b07bf9dc77c0';

    // Menampilkan Halaman Form Kuesioner Baru
    public function create()
    {
        return view('survey.create');
    }

    // Memproses Input Kuesioner, Simpan ke Database & Kirim ke Webhook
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

        $survey = Survey::create(array_merge($validated, [
            'user_id'          => Auth::id(),
            'invite_token'     => $inviteToken,
            'respondent_name'  => $validated['respondent_name'] ?: (Auth::user()->name ?? 'Owner / Analis'),
            'respondent_role'  => $validated['respondent_role'] ?: 'Owner / Penilai Utama',
            'total_percentage' => $calculated['percentage'],
            'health_category'  => $calculated['category'],
            'recommendation'   => $calculated['recommendation'],
        ]));

        $this->sendWebhook('SURVEY_CREATED', $survey, Auth::user() ? Auth::user()->name : 'Guest');

        return redirect()->route('businesses')->with('success', 'Unit usaha baru berhasil disimpan dan link undangan responden sudah siap dibagikan!');
    }

    // Halaman Kuesioner Publik untuk Responden yang Diundang
    public function showInvite($token)
    {
        $anchorSurvey = Survey::where('invite_token', $token)->latest()->firstOrFail();

        return view('survey.invite', [
            'token'          => $token,
            'businessName'   => $anchorSurvey->business_name,
            'businessSector' => $anchorSurvey->business_sector,
        ]);
    }

    // Menyimpan Jawaban Responden Undangan & Mengirim Webhook
    public function storeInvite(Request $request, $token)
    {
        $anchorSurvey = Survey::where('invite_token', $token)->latest()->firstOrFail();

        $validated = $request->validate([
            'respondent_name' => 'required|string|max:255',
            'respondent_role' => 'nullable|string|max:255',
            'score_ov'        => 'required|integer|between:1,5',
            'score_ldi'       => 'required|integer|between:1,5',
            'score_ins'       => 'required|integer|between:1,5',
            'score_ops'       => 'required|integer|between:1,5',
            'score_weq'       => 'required|integer|between:1,5',
            'score_ect'       => 'required|integer|between:1,5',
        ]);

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

        $this->sendWebhook('SURVEY_RESPONDENT_SUBMITTED', $survey, $validated['respondent_name']);

        return redirect()->route('survey.invite', $token)->with(
            'success',
            'Terima kasih, ' . $validated['respondent_name'] . '! Jawaban Anda untuk ' . $anchorSurvey->business_name . ' telah tercatat.'
        );
    }

    // Menampilkan Halaman Edit Kuesioner
    public function edit($id)
    {
        $survey = Survey::where('user_id', Auth::id())->findOrFail($id);
        return view('survey.edit', compact('survey'));
    }

    // Memproses Perubahan Data Kuesioner & Kirim Update ke Webhook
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

        $this->sendWebhook('SURVEY_UPDATED', $survey, Auth::user() ? Auth::user()->name : 'Guest');

        return redirect()->route('businesses')->with('success', 'Data audit ' . $survey->business_name . ' berhasil diperbarui dan disinkronkan ke webhook!');
    }

    // Menghapus Data Asesmen
    public function destroy($id)
    {
        $survey = Survey::where('user_id', Auth::id())->findOrFail($id);
        $name = $survey->business_name;
        $survey->delete();

        return redirect()->route('businesses')->with('success', 'Data usaha ' . $name . ' berhasil dihapus!');
    }

    // Menggabungkan Seluruh Responden per Usaha untuk Akumulasi Eksekutif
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

    private function sendWebhook(string $event, Survey $survey, string $actorName): void
    {
        try {
            Http::timeout(5)->post(self::WEBHOOK_URL, [
                'event'            => $event,
                'actor'            => $actorName,
                'respondent_name'  => $survey->respondent_name,
                'respondent_role'  => $survey->respondent_role,
                'invite_token'     => $survey->invite_token,
                'business_name'    => $survey->business_name,
                'business_sector'  => $survey->business_sector,
                'health_category'  => $survey->health_category,
                'total_percentage' => $survey->total_percentage,
                'scores' => [
                    'OV'  => $survey->score_ov,
                    'LDI' => $survey->score_ldi,
                    'INS' => $survey->score_ins,
                    'OPS' => $survey->score_ops,
                    'WEQ' => $survey->score_weq,
                    'ECT' => $survey->score_ect,
                ],
                'timestamp'        => now()->toIso8601String(),
            ]);
        } catch (\Exception $e) {
            // Fail-safe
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