<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    private function getWebhookUrl(): string
    {
        return (string) env('WEBHOOK_RESET_PASSWORD_URL', '');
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

        $mailSent = false;

        // 1. Kirim Email Nyata ke Inbox Pengguna via SMTP Gmail
        try {
            $mailer = Mail::mailer('smtp');
            if (method_exists($mailer, 'getSymfonyTransport')) {
                $transport = $mailer->getSymfonyTransport();
                if (method_exists($transport, 'setTimeout')) {
                    $transport->setTimeout(8);
                }
            }

            $mailer->raw(
                "Halo {$user->name},\n\nKode verifikasi pemulihan kata sandi akun TAIKO & U Anda adalah:\n\n{$resetToken}\n\nMasukkan kode di atas pada halaman web untuk membuat kata sandi baru.\n\nSalam,\nTim Pengembang TAIKO & U",
                function ($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Kode Pemulihan Kata Sandi Akun - TAIKO & U');
                }
            );
            $mailSent = true;
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email reset sandi: ' . $e->getMessage());
        }

        // 2. Kirim Payload ke Webhook jika URL dikonfigurasi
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
                Log::warning('Gagal mengirim payload webhook reset sandi: ' . $e->getMessage());
            }
        }

        $statusMessage = $mailSent
            ? 'Kode verifikasi pemulihan sandi telah dikirimkan ke Email Anda.'
            : 'Kode verifikasi dibuat, namun pengiriman email SMTP belum berhasil/timeout. Cek Deploy Logs di Railway.';

        return redirect()->route('password.reset', ['email' => $user->email])
            ->with('status', $statusMessage);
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
            $mailer = Mail::mailer('smtp');
            if (method_exists($mailer, 'getSymfonyTransport')) {
                $transport = $mailer->getSymfonyTransport();
                if (method_exists($transport, 'setTimeout')) {
                    $transport->setTimeout(8);
                }
            }

            $mailer->raw(
                "Halo {$user->name},\n\nKata sandi akun TAIKO & U Anda telah berhasil diperbarui. Jika Anda tidak melakukan perubahan ini, segera hubungi admin sistem.",
                function ($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Kata Sandi Berhasil Diperbarui - TAIKO & U');
                }
            );
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email konfirmasi reset sandi: ' . $e->getMessage());
        }

        // 2. Kirim konfirmasi ke webhook jika URL dikonfigurasi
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
                Log::warning('Gagal mengirim konfirmasi webhook reset sandi: ' . $e->getMessage());
            }
        }

        return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui! Silakan masuk dengan sandi baru.');
    }
}