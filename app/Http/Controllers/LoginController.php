<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function register(Request $request){
        $user = new User();
        $user->username = $request->input('username');
        $user->name = $request->input('name');
        $user->last_name = $request->input('last_name');
        $user->email = $request->input('email');
        $user->password = $request->input('password');

        $user->save();

        Auth::login($user);
        return redirect('/profile');
    }

    public function profile(): View{
        return view('login.perfil');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if(Auth::attempt($credentials)){
            $user = User::where('email', $request->input('email'))->first();

            if (!$user || !Hash::check($request->input('password'), $user->password)) {
                return redirect('/')->with('error', 'Credenciales incorrectas');
            }
            Auth::login($user);
            $request->session()->regenerate();
            return redirect('/profile')->with('login', 'Se inicio correctamente la sesion');
        }

        return redirect('/')->with('error', 'Credenciales incorrectas');
    }
}
