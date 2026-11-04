<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class SurveyController extends Controller
{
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
            'score_ov'        => 'required|integer|between:1,5',
            'score_ldi'       => 'required|integer|between:1,5',
            'score_ins'       => 'required|integer|between:1,5',
            'score_ops'       => 'required|integer|between:1,5',
            'score_weq'       => 'required|integer|between:1,5',
            'score_ect'       => 'required|integer|between:1,5',
        ]);

        $calculated = $this->calculateHealth($validated);

        // 1. Simpan Data ke Database Supabase
        $survey = Survey::create(array_merge($validated, [
            'user_id'          => Auth::id(),
            'total_percentage' => $calculated['percentage'],
            'health_category'  => $calculated['category'],
            'recommendation'   => $calculated['recommendation'],
        ]));

        // 2. Kirim Data Otomatis ke Webhook.site
        try {
            Http::timeout(5)->post('https://webhook.site/8171ba65-3c39-4da5-9b29-b07bf9dc77c0', [
                'event'            => 'SURVEY_CREATED',
                'user'             => Auth::user() ? Auth::user()->name : 'Guest',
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
            // Jika ada gangguan jaringan, flow penyimpanan tetap aman
        }

        return redirect()->route('businesses')->with('success', 'Unit usaha baru berhasil disimpan dan data terkirim ke webhook!');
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
            'score_ov'        => 'required|integer|between:1,5',
            'score_ldi'       => 'required|integer|between:1,5',
            'score_ins'       => 'required|integer|between:1,5',
            'score_ops'       => 'required|integer|between:1,5',
            'score_weq'       => 'required|integer|between:1,5',
            'score_ect'       => 'required|integer|between:1,5',
        ]);

        $calculated = $this->calculateHealth($validated);

        // Update ke Database
        $survey->update(array_merge($validated, [
            'total_percentage' => $calculated['percentage'],
            'health_category'  => $calculated['category'],
            'recommendation'   => $calculated['recommendation'],
        ]));

        // Kirim Update ke Webhook.site
        try {
            Http::timeout(5)->post('https://webhook.site/8171ba65-3c39-4da5-9b29-b07bf9dc77c0', [
                'event'            => 'SURVEY_UPDATED',
                'user'             => Auth::user() ? Auth::user()->name : 'Guest',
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

    // Helper Fungsi Kalkulasi Skor & Rekomendasi
    private function calculateHealth($data)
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
            'recommendation' => $recommendation
        ];
    }
}