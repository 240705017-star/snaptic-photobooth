<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpCodeMail;
use App\Models\TrustedDevice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirect(string $provider)
    {
        abort_unless(in_array($provider, ['google', 'facebook']), 404);

        $driver = Socialite::driver($provider);
        if ($provider === 'google') {
            return $driver->with(['prompt' => 'select_account'])->redirect();
        }

        return $driver->redirect();
    }

    public function callback(Request $request, string $provider)
    {
        abort_unless(in_array($provider, ['google', 'facebook']), 404);

        $socialUser = Socialite::driver($provider)->user();
        $idColumn = $provider . '_id';

        $user = User::updateOrCreate(
            ['email' => $socialUser->getEmail()],
            [
                'name'     => $socialUser->getName(),
                $idColumn  => $socialUser->getId(),
                'avatar'   => $socialUser->getAvatar(),
                'password' => bcrypt(Str::random(24)),
            ]
        );

        // 1. Cek apakah perangkat ini sudah tepercaya
        $deviceToken = $request->cookie('trusted_device_token');
        if ($deviceToken) {
            $trusted = TrustedDevice::where('user_id', $user->id)
                ->where('token_hash', hash('sha256', $deviceToken))
                ->first();

            if ($trusted) {
                $trusted->update(['last_used_at' => now()]);
                Auth::login($user);

                return redirect()->intended(url('/'));
            }
        }

        // 2. Perangkat baru -> buat & kirim OTP 6 digit
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->update([
            'otp_code'       => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        try {
            Mail::to($user->email)->send(new OtpCodeMail($otp));
        } catch (\Throwable $e) {
            report($e);
        }

        session([
            'otp_user_id' => $user->id,
            'otp_email'   => $user->email,
        ]);

        return redirect()->route('otp.form');
    }

    public function showOtpForm()
    {
        abort_unless(session()->has('otp_user_id'), 403);
        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user = User::findOrFail(session('otp_user_id'));

        if ($user->otp_code !== $request->code || now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['code' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }

        $user->update([
            'otp_code'          => null,
            'otp_expires_at'    => null,
            'email_verified_at' => now(),
        ]);

        // 3. Catat perangkat ini sebagai tepercaya (1 tahun)
        $plainToken = Str::random(64);
        TrustedDevice::create([
            'user_id'      => $user->id,
            'token_hash'   => hash('sha256', $plainToken),
            'user_agent'   => substr((string) $request->userAgent(), 0, 255),
            'ip_address'   => $request->ip(),
            'last_used_at' => now(),
        ]);

        Cookie::queue(
            'trusted_device_token',
            $plainToken,
            60 * 24 * 365,
            '/',
            null,
            config('session.secure', app()->environment('production')),
            true
        );

        session()->forget(['otp_user_id', 'otp_email']);
        Auth::login($user);

        return redirect()->intended(url('/'));
    }

    public function resendOtp(Request $request)
    {
        $userId = session('otp_user_id');
        if (!$userId) {
            return redirect()->route('login')->withErrors(['code' => 'Sesi verifikasi berakhir. Silakan login ulang.']);
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login')->withErrors(['code' => 'Akun tidak ditemukan.']);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->update([
            'otp_code'       => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        try {
            Mail::to($user->email)->send(new OtpCodeMail($otp));
            return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Gagal mengirim email OTP. Pastikan pengaturan MAIL_* SMTP di Railway sudah benar.');
        }
    }
}
