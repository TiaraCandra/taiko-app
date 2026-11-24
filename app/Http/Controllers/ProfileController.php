<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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

        if ($passwordChanged) {
            $webhookUrl = (string) env('WEBHOOK_RESET_PASSWORD_URL', '');
            if ($webhookUrl !== '') {
                try {
                    Http::timeout(3)->withoutVerifying()->post($webhookUrl, [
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
            ? 'Profil dan kata sandi berhasil diperbarui!'
            : 'Profil dan informasi akun berhasil diperbarui!';

        return back()->with('success', $message);
    }
}