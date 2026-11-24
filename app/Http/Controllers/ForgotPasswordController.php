<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    private function getWebhookUrl(): string
    {
        return (string) env(
            'WEBHOOK_RESET_PASSWORD_URL',
            ''
        );
    }

    // Menampilkan halaman form minta reset sandi
    public function showLinkRequestForm()
    {
        $viewName = view()->exists('auth.forgot-password') ? 'auth.forgot-password' : 'auth.forget-password';
        return view($viewName);
    }

    // Mengirim token reset sandi ke Email pengguna & Webhook
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Alamat email tersebut tidak terdaftar di sistem kami.',
        ]);

        $user = User::where('email', $request->email)->first();

        // Buat token sementara 6 karakter acak
        $resetToken = strtoupper(Str::random(6));

        // Simpan token sementara ke user
        $user->remember_token = $resetToken;
        $user->save();

        // 1. Kirim Email Nyata ke Inbox Pengguna via SMTP Gmail
        try {
            Mail::raw(
                "Halo {$user->name},\n\nKode verifikasi pemulihan kata sandi akun TAIKO & U Anda adalah:\n\n{$resetToken}\n\nMasukkan kode di atas pada halaman web untuk membuat kata sandi baru.\n\nSalam,\nTim Pengembang TAIKO & U",
                function ($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Kode Pemulihan Kata Sandi Akun - TAIKO & U');
                }
            );
        } catch (\Throwable $e) {
            // Fail-safe jika SMTP bermasalah agar flow tidak crash
        }

        // 2. Kirim Payload ke Webhook
        $webhookUrl = $this->getWebhookUrl();
        if ($webhookUrl !== '') {
            try {
                Http::timeout(5)->post($webhookUrl, [
                    'event'        => 'PASSWORD_RESET_REQUESTED',
                    'user_name'    => $user->name,
                    'email'        => $user->email,
                    'reset_code'   => $resetToken,
                    'action_url'   => route('password.reset', ['email' => $user->email]),
                    'message'      => "Halo {$user->name}, kode verifikasi pemulihan sandi Anda adalah: {$resetToken}",
                    'requested_at' => now()->toIso8601String(),
                ]);
            } catch (\Throwable $e) {
                // Fail-safe jika ada masalah jaringan webhook
            }
        }

        return redirect()->route('password.reset', ['email' => $user->email])
            ->with('status', 'Kode verifikasi pemulihan sandi telah dikirimkan ke Email Anda dan tercatat di Webhook!');
    }

    // Menampilkan form untuk memasukkan kode verifikasi & password baru
    public function showResetForm(Request $request)
    {
        $email = $request->query('email');
        return view('auth.reset-password', compact('email'));
    }

    // Memproses perubahan kata sandi
    public function reset(Request $request)
    {
        $request->validate([
            'email'                 => 'required|email|exists:users,email',
            'token'                 => 'required|string',
            'password'              => 'required|min:6|confirmed',
        ], [
            'password.confirmed'    => 'Konfirmasi password baru tidak cocok.',
            'password.min'          => 'Password minimal 6 karakter.',
        ]);

        $user = User::where('email', $request->email)->first();

        // Validasi apakah kode verifikasi sesuai dengan token
        if ($user->remember_token !== strtoupper(trim($request->token))) {
            return back()->withErrors(['token' => 'Kode verifikasi salah atau sudah kadaluarsa.'])->withInput();
        }

        // Simpan sandi baru & hapus token sementara
        $user->password = Hash::make($request->password);
        $user->remember_token = null;
        $user->save();

        // 1. Kirim Email Konfirmasi Sukses ke Inbox Pengguna
        try {
            Mail::raw(
                "Halo {$user->name},\n\nKata sandi akun TAIKO & U Anda telah berhasil diperbarui. Jika Anda tidak melakukan perubahan ini, segera hubungi admin sistem.",
                function ($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Kata Sandi Berhasil Diperbarui - TAIKO & U');
                }
            );
        } catch (\Throwable $e) {
            // Fail-safe
        }

        // 2. Kirim konfirmasi ke webhook
        $webhookUrl = $this->getWebhookUrl();
        if ($webhookUrl !== '') {
            try {
                Http::timeout(5)->post($webhookUrl, [
                    'event'        => 'PASSWORD_RESET_SUCCESSFUL',
                    'email'        => $user->email,
                    'user_name'    => $user->name,
                    'updated_at'   => now()->toIso8601String(),
                ]);
            } catch (\Throwable $e) {
                // Fail-safe
            }
        }

        return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui! Silakan masuk dengan sandi baru.');
    }
}