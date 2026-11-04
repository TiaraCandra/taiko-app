<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    // Menampilkan halaman form minta reset sandi
    public function showLinkRequestForm()
    {
        $viewName = view()->exists('auth.forgot-password') ? 'auth.forgot-password' : 'auth.forget-password';
        return view($viewName);
    }

    // Mengirim token reset sandi ke Webhook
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

        // Kirim Payload ke Webhook.site
        try {
            Http::timeout(5)->post('https://webhook.site/8171ba65-3c39-4da5-9b29-b07bf9dc77c0', [
                'event'        => 'PASSWORD_RESET_REQUESTED',
                'user_name'    => $user->name,
                'email'        => $user->email,
                'reset_code'   => $resetToken,
                'action_url'   => route('password.reset', ['email' => $user->email]),
                'message'      => "Halo {$user->name}, kode verifikasi pemulihan sandi Anda adalah: {$resetToken}",
                'requested_at' => now()->toIso8601String(),
            ]);
        } catch (\Exception $e) {
            // Fail-safe jika ada masalah jaringan
        }

        return redirect()->route('password.reset', ['email' => $user->email])
            ->with('status', 'Kode verifikasi pemulihan sandi telah dikirimkan via Webhook/Email!');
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

        // Kirim konfirmasi ke webhook
        try {
            Http::timeout(5)->post('https://webhook.site/8171ba65-3c39-4da5-9b29-b07bf9dc77c0', [
                'event'        => 'PASSWORD_RESET_SUCCESSFUL',
                'email'        => $user->email,
                'user_name'    => $user->name,
                'updated_at'   => now()->toIso8601String(),
            ]);
        } catch (\Exception $e) {
            // Fail-safe
        }

        return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui! Silakan masuk dengan sandi baru.');
    }
}