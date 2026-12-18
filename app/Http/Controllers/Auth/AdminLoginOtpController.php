<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminLoginOtpController extends Controller
{
    /**
     * Show the "enter your admin login code" form. Only reachable while a
     * password check has already succeeded and is waiting on the OTP step
     * (see AuthenticatedSessionController::store()).
     */
    public function notice(Request $request): View|RedirectResponse
    {
        $userId = $request->session()->get('pending_admin_otp_user_id');
        $user = $userId ? User::find($userId) : null;

        if (!$user) {
            return redirect()->route('login');
        }

        return view('auth.admin-otp', ['pendingEmail' => $user->email]);
    }

    public function cancel(Request $request): RedirectResponse
    {
        $request->session()->forget('pending_admin_otp_user_id');

        return redirect()->route('login');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $userId = $request->session()->get('pending_admin_otp_user_id');
        $user = $userId ? User::find($userId) : null;

        if (!$user || !$user->isAdmin()) {
            $request->session()->forget('pending_admin_otp_user_id');
            return redirect()->route('login')->withErrors(['code' => 'Your session expired, please log in again.']);
        }

        if (!$user->isLoginOtpValid($request->input('code'))) {
            return back()->withErrors(['code' => 'That code is invalid or has expired.']);
        }

        $user->clearLoginOtp();
        $request->session()->forget('pending_admin_otp_user_id');

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function resend(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('pending_admin_otp_user_id');
        $user = $userId ? User::find($userId) : null;

        if (!$user || !$user->isAdmin()) {
            $request->session()->forget('pending_admin_otp_user_id');
            return redirect()->route('login');
        }

        $user->sendAdminLoginOtp();

        return back()->with('status', 'A new code has been sent to your email.');
    }
}
