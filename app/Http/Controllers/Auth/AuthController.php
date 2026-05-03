<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
   public function login(Request $request)
    {
        // ১. ইনপুট ভ্যালিডেশন
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // ২. লগইন করার চেষ্টা (Attempt)
        // 'remember' ফিল্ডটি ঐচ্ছিক, ইউজারকে লগইন অবস্থায় ধরে রাখার জন্য
        if (Auth::attempt($credentials, $request->has('remember'))) {
            
            // সেশন জেনারেট করা
            $request->session()->regenerate();

            // ইউজারকে কাঙ্খিত পেজে অথবা প্রোফাইলে পাঠানো
            return redirect()->intended('/profile')->with('success', 'Logged in successfully!');
        }

        // ৩. যদি লগইন ব্যর্থ হয়
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // লগআউট লজিক
    public function logout(Request $request)
    {
        Auth::logout();

        // সেশন ইনভ্যালিডেট এবং টোকেন রিসেট করা (নিরাপত্তার জন্য)
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out.');
    }



public function sendResetLink(Request $request) {
    $request->validate(['email' => 'required|email']);

    // The broker handles token creation and emailing the notification
    $status = Password::broker()->sendResetLink(
        $request->only('email')
    );

    return $status === Password::RESET_LINK_SENT
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
}

public function reset(Request $request) {
    $status = Password::broker()->reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->setRememberToken(Str::random(60));

            $user->save();
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
}

public function showLinkRequestForm(Request $request){
 return view('pages.user.forgot-password');
}

public function showResetForm(Request $request, $token = null)
{
    return view('pages.user.reset-password')->with(
        ['token' => $token, 'email' => $request->email]
    );
}
}
