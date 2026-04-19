<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;
use Illuminate\Support\Str;

class SocialiteController extends Controller
{
    public function redirect(){
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function callback(Request $request) {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (Throwable $e) {
            Log::error('Google login error detail', [
                'exception' => $e, 
            ]);

            return redirect('/')->with('error', 'Error: ' . $e->getMessage());
        }
        $user = User::where('email', $googleUser->getEmail())->first();
        if ($user) {
            return $this->loginUser($user, 'Se inició sesión con Google');
        }
        $request->session()->put('google_profile_pending', [
            'email' => $googleUser->getEmail(),
            'name' => $googleUser->getName(),
        ]);
        return redirect('/auth/google/complete-profile');
    }

    public function showGoogleCompleteProfile(Request $request): View
    {
        $googleData = $request->session()->get('google_profile_pending');
        if (!$googleData) {
            abort(404);
        }
        return view('login.complete-profile', compact('googleData'));
    }

    public function completeGoogleProfile(Request $request) {
        $googleData = $request->session()->get('google_profile_pending');
        if (!$googleData) {
            return redirect('/')->with('error', 'Sesión expirada.');
        }
        $validated = $request->validate([
            'username'  => 'required|string|max:255|alpha_dash|unique:users,username',
            'name'      => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
        ]);
        $user = User::create([
            'username'          => $validated['username'],
            'name'              => $validated['name'],
            'last_name'         => $validated['last_name'],
            'email'             => $googleData['email'],
            'email_verified_at' => now(),
            'password'          => Hash::make($request->password ?? Str::random(16)),
        ]);
        $request->session()->forget('google_profile_pending');
        return $this->loginUser($user, 'Perfil completado con éxito');
    }

    private function loginUser($user, $message) {
        Auth::login($user);
        request()->session()->regenerate();
        return redirect('/profile')->with('login', $message);
    }
}