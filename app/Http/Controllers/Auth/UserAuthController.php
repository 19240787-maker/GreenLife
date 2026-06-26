<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Mail\OtpLoginMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class UserAuthController extends Controller
{
    // ── Register ──────────────────────────────────────────────────────

    public function showRegister()
    {
        if (Auth::check() && Auth::user()->hasRole('user')) {
            return redirect()->route('home');
        }
        return view('frontend.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
        ], [
            'name.required'         => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah digunakan akun lain.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 8 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $role = Role::where('name', 'user')->first();
        if ($role) $user->roles()->attach($role->id);

        Auth::login($user);

        return redirect()->route('home')
            ->with('success', "Selamat datang, {$user->name}! Akun Anda berhasil dibuat.");
    }

    // ── Login (2-step OTP untuk customer) ────────────────────────────

    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->hasRole('pemilik') || $user->hasRole('admin')) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home');
        }
        return view('frontend.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cek credentials dulu tanpa login penuh
        if (!Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $user = Auth::user();

        // Jika admin/pemilik login dari halaman user → arahkan ke admin panel
        if ($user->hasRole('pemilik') || $user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        // Customer: kirim OTP
        Auth::logout();

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->update([
            'otp_code'       => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        session([
            'user_otp_id'       => $user->id,
            'user_otp_remember' => $request->boolean('remember'),
        ]);

        try {
            Mail::to($user->email)->send(new \App\Mail\UserOtpMail($otp, $user->name));
        } catch (\Exception $e) {
            \Log::error('User OTP mail failed: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Gagal mengirim OTP: ' . $e->getMessage()])->onlyInput('email');
        }

        return back()->with('otp_required', true)
                     ->with('info', "Kode OTP telah dikirim ke {$user->email}. Berlaku 10 menit.");
    }

    public function verifyLoginOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6'], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits'   => 'Kode OTP harus 6 digit.',
        ]);

        $userId = session('user_otp_id');
        if (!$userId) {
            return redirect()->route('user.login')
                ->withErrors(['email' => 'Sesi habis, silakan login ulang.']);
        }

        $user = User::find($userId);

        if (!$user || $user->otp_code !== $request->otp) {
            return back()->withErrors(['otp' => 'Kode OTP salah.'])->with('otp_required', true);
        }

        if (now()->isAfter($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan login ulang.'])->with('otp_required', true);
        }

        $user->update(['otp_code' => null, 'otp_expires_at' => null]);

        Auth::login($user, session('user_otp_remember', false));
        session()->forget(['user_otp_id', 'user_otp_remember']);
        $request->session()->regenerate();

        return redirect()->intended(route('home'))
            ->with('success', "Selamat datang kembali, {$user->name}!");
    }

    // ── Logout ────────────────────────────────────────────────────────

    public function logout(Request $request)
    {
        if (Auth::check()) Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')
            ->with('success', 'Anda berhasil keluar.');
    }

    // ── Lupa Password (OTP) ───────────────────────────────────────────

    public function showForgotPassword()
    {
        return view('frontend.auth.forgot-password');
    }

    public function sendResetOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email'], [
            'email.required' => 'Email wajib diisi.',
            'email.exists'   => 'Email tidak ditemukan.',
        ]);

        $user = User::where('email', $request->email)->first();

        // Hanya customer yang bisa reset lewat sini
        if (!$user->hasRole('user')) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->update([
            'otp_code'       => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        session(['reset_otp_email' => $user->email]);

        try {
            Mail::to($user->email)->send(new \App\Mail\UserOtpMail($otp, $user->name, 'reset'));
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim OTP: ' . $e->getMessage()]);
        }

        return redirect()->route('user.reset-password')
            ->with('info', "Kode OTP telah dikirim ke {$user->email}.");
    }

    public function showResetPassword()
    {
        if (!session('reset_otp_email')) {
            return redirect()->route('user.forgot-password');
        }
        return view('frontend.auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'otp'                  => 'required|digits:6',
            'password'             => ['required', 'confirmed', Password::min(8)],
            'password_confirmation'=> 'required',
        ], [
            'otp.required'          => 'Kode OTP wajib diisi.',
            'otp.digits'            => 'Kode OTP harus 6 digit.',
            'password.required'     => 'Password baru wajib diisi.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        $email = session('reset_otp_email');
        if (!$email) {
            return redirect()->route('user.forgot-password')
                ->withErrors(['email' => 'Sesi habis, ulangi dari awal.']);
        }

        $user = User::where('email', $email)->first();

        if (!$user || $user->otp_code !== $request->otp) {
            return back()->withErrors(['otp' => 'Kode OTP salah.']);
        }

        if (now()->isAfter($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa.']);
        }

        $user->update([
            'password'       => Hash::make($request->password),
            'otp_code'       => null,
            'otp_expires_at' => null,
        ]);

        session()->forget('reset_otp_email');

        return redirect()->route('user.login')
            ->with('success', 'Password berhasil diperbarui. Silakan masuk.');
    }
}
