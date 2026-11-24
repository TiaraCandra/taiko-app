<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:6|confirmed',
        ]);

        $passwordChanged = false;

        // Cek jika user ingin mengganti password
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
            }
            $user->password = Hash::make($request->new_password);
            $passwordChanged = true;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        // Kirim pemberitahuan ke email & webhook HANYA jika kata sandi diubah
        if ($passwordChanged) {
            try {
                $mailer = Mail::mailer('smtp');
                if (method_exists($mailer, 'getSymfonyTransport')) {
                    $transport = $mailer->getSymfonyTransport();
                    if (method_exists($transport, 'setTimeout')) {
                        $transport->setTimeout(8);
                    }
                }

                $mailer->raw(
                    "Halo {$user->name},\n\nKata sandi akun TAIKO & U Anda baru saja berhasil diubah pada " . now()->format('d M Y, H:i') . " WIB.\n\nJika Anda tidak merasa melakukan perubahan ini, segera amankan akun Anda.\n\nSalam,\nTim TAIKO & U",
                    function ($message) use ($user) {
                        $message->to($user->email)
                                ->subject('Pemberitahuan Keamanan: Kata Sandi Diubah - TAIKO & U');
                    }
                );
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim email pemberitahuan ubah sandi: ' . $e->getMessage());
            }

            $webhookUrl = (string) env('WEBHOOK_RESET_PASSWORD_URL', '');
            if ($webhookUrl !== '') {
                try {
                    Http::timeout(5)->post($webhookUrl, [
                        'event'      => 'PASSWORD_CHANGED',
                        'user_name'  => $user->name,
                        'email'      => $user->email,
                        'changed_at' => now()->toIso8601String(),
                    ]);
                } catch (\Throwable $e) {
                    Log::warning('Gagal mengirim webhook ubah sandi: ' . $e->getMessage());
                }
            }
        }

        $message = $passwordChanged
            ? 'Profil & kata sandi diperbarui! Pemberitahuan keamanan telah dikirim ke email Anda.'
            : 'Profil dan informasi akun berhasil diperbarui!';

        return back()->with('success', $message);
    }
}