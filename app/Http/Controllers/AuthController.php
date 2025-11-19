<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! password_verify($validated['password'], $user->password) || ! $user->is_active) {
            return back()->withErrors([
                'email' => 'Email atau password tidak sesuai, atau akun tidak aktif.',
            ])->withInput();
        }

        Auth::login($user);
        $user->last_login_at = now();
        $user->save();

        return redirect()->route('dashboard');
    }

    public function showLoginOtpForm(): RedirectResponse|View
    {
        if (! Session::has('login_pending_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.login-otp');
    }

    public function verifyLoginOtp(Request $request): RedirectResponse
    {
        if (! Session::has('login_pending_user_id')) {
            return redirect()->route('login');
        }

        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = User::find(Session::get('login_pending_user_id'));

        if (! $user) {
            Session::forget('login_pending_user_id');

            return redirect()->route('login');
        }

        $otp = OtpCode::where('email', $user->email)
            ->where('type', 'login')
            ->where('is_used', false)
            ->latest()
            ->first();

        if (! $otp || ! $otp->isValidFor($request->string('code'), 'login')) {
            return back()->withErrors([
                'code' => 'Kode OTP salah atau sudah kadaluarsa.',
            ])->withInput();
        }

        $otp->is_used = true;
        $otp->save();

        Auth::login($user);
        $user->last_login_at = now();
        $user->save();

        Session::forget('login_pending_user_id');

        return redirect()->route('dashboard');
    }

    public function resendLoginOtp(): RedirectResponse
    {
        if (! Session::has('login_pending_user_id')) {
            return redirect()->route('login');
        }

        $user = User::find(Session::get('login_pending_user_id'));

        if (! $user) {
            Session::forget('login_pending_user_id');

            return redirect()->route('login');
        }

        $otp = OtpCode::generate($user->email, $user->id, 'login');

        Mail::to($user->email)->send(new OtpMail(
            $otp->code,
            'Kode OTP Login - Monitoring Surat Desa',
            'Gunakan kode berikut untuk menyelesaikan proses login. Kode berlaku selama 5 menit.',
        ));

        return back()->with('status', 'Kode OTP baru telah dikirim ke email Anda.');
    }

    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'phone' => $validated['phone'] ?? null,
            'role' => 'warga',
            'is_active' => true,
        ]);

        $otp = OtpCode::generate($user->email, $user->id, 'register');

        Mail::to($user->email)->send(new OtpMail(
            $otp->code,
            'Kode OTP Registrasi - Monitoring Surat Desa',
            'Gunakan kode berikut untuk mengaktifkan akun Anda. Kode berlaku selama 5 menit.',
        ));

        Session::put('register_pending_user_id', $user->id);

        return redirect()->route('register.otp.show')->with('status', 'Registrasi berhasil dibuat. Silakan cek email untuk kode OTP.');
    }

    public function showRegisterOtpForm(): RedirectResponse|View
    {
        if (! Session::has('register_pending_user_id')) {
            return redirect()->route('register');
        }

        return view('auth.register-otp');
    }

    public function verifyRegisterOtp(Request $request): RedirectResponse
    {
        if (! Session::has('register_pending_user_id')) {
            return redirect()->route('register');
        }

        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = User::find(Session::get('register_pending_user_id'));

        if (! $user) {
            Session::forget('register_pending_user_id');

            return redirect()->route('register');
        }

        $otp = OtpCode::where('email', $user->email)
            ->where('type', 'register')
            ->where('is_used', false)
            ->latest()
            ->first();

        if (! $otp || ! $otp->isValidFor($request->string('code'), 'register')) {
            return back()->withErrors([
                'code' => 'Kode OTP salah atau sudah kadaluarsa.',
            ])->withInput();
        }

        $otp->is_used = true;
        $otp->save();

        $user->email_verified_at = now();
        $user->last_login_at = now();
        $user->save();

        Auth::login($user);

        Session::forget('register_pending_user_id');

        return redirect()->route('dashboard');
    }

    public function resendRegisterOtp(): RedirectResponse
    {
        if (! Session::has('register_pending_user_id')) {
            return redirect()->route('register');
        }

        $user = User::find(Session::get('register_pending_user_id'));

        if (! $user) {
            Session::forget('register_pending_user_id');

            return redirect()->route('register');
        }

        $otp = OtpCode::generate($user->email, $user->id, 'register');

        Mail::to($user->email)->send(new OtpMail(
            $otp->code,
            'Kode OTP Registrasi - Monitoring Surat Desa',
            'Gunakan kode berikut untuk mengaktifkan akun Anda. Kode berlaku selama 5 menit.',
        ));

        return back()->with('status', 'Kode OTP baru telah dikirim ke email Anda.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
