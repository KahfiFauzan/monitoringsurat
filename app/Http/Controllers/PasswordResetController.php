<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function showRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if ($user) {
            $otp = OtpCode::generate($user->email, $user->id, 'reset_password');

            Mail::to($user->email)->send(new OtpMail(
                $otp->code,
                'Kode OTP Reset Password - Monitoring Surat Desa',
                'Gunakan kode berikut untuk mengatur ulang password akun Anda. Kode berlaku selama 5 menit.',
            ));
        }

        return redirect()->route('password.reset.otp.show')->with('status', 'Jika email terdaftar, kode OTP telah dikirim.');
    }

    public function showResetForm(): View
    {
        return view('auth.reset-password-otp');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Email tidak terdaftar.',
            ])->withInput();
        }

        $otp = OtpCode::where('email', $user->email)
            ->where('type', 'reset_password')
            ->where('is_used', false)
            ->latest()
            ->first();

        if (! $otp || ! $otp->isValidFor($validated['code'], 'reset_password')) {
            return back()->withErrors([
                'code' => 'Kode OTP salah atau sudah kadaluarsa.',
            ])->withInput();
        }

        $otp->is_used = true;
        $otp->save();

        // Pastikan password baru tidak sama dengan password lama
        if (Hash::check($validated['password'], $user->password)) {
            return back()->withErrors([
                'password' => 'Password baru tidak boleh sama dengan password lama.',
            ])->withInput([
                'email' => $validated['email'],
                'code' => $validated['code'],
            ]);
        }

        $user->password = $validated['password'];
        if (! $user->email_verified_at) {
            $user->email_verified_at = now();
        }
        $user->save();

        return redirect()->route('login')->with('status', 'Password berhasil direset. Silakan login.');
    }
}
