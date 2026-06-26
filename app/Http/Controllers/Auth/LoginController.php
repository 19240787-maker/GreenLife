<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpLoginMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Step 1: Verifikasi email+password, kirim OTP untuk admin/pemilik
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $user = Auth::user();

        // Hanya admin/pemilik yang bisa pakai panel ini
        if (!$user->hasRole('admin') && !$user->hasRole('pemilik')) {
            Auth::logout();
            return back()->withErrors(['email' => 'Akun ini tidak memiliki akses admin.'])->onlyInput('email');
        }

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'otp_code'       => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        // Simpan pending user di session, logout dulu agar aman
        session(['otp_user_id' => $user->id, 'otp_remember' => $request->boolean('remember')]);
        Auth::logout();

        // Kirim OTP via email
        try {
            Mail::to($user->email)->send(new OtpLoginMail($otp, $user->name));
        } catch (\Exception $e) {
            \Log::error('OTP mail failed: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Gagal mengirim OTP: ' . $e->getMessage()]);
        }

        return back()->with('otp_required', true)
                     ->with('info', "Kode OTP telah dikirim ke {$user->email}. Periksa folder Inbox dan Spam.");
    }

    /**
     * Step 2: Verifikasi OTP
     */
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);

        $userId = session('otp_user_id');
        if (!$userId) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi habis, silakan login ulang.']);
        }

        $user = \App\Models\User::find($userId);

        if (!$user || $user->otp_code !== $request->otp) {
            return back()->withErrors(['otp' => 'Kode OTP salah.'])->with('otp_required', true);
        }

        if (now()->isAfter($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa.'])->with('otp_required', true);
        }

        // Hapus OTP setelah dipakai
        $user->update(['otp_code' => null, 'otp_expires_at' => null]);

        Auth::login($user, session('otp_remember', false));
        session()->forget(['otp_user_id', 'otp_remember']);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
                         ->with('success', "Selamat datang, {$user->name}!");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
