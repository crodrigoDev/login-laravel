<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{

    // Mostrar vistas
    public function showLoginForm(){
        if(Auth::check()){
            return redirect()->route('profile.show');
        }
        return view('login.index');
    }

    public function profile(): View{
        return view('login.perfil');
    }

    public function showForgotForm(): View
    {
        return view('login.forgot-password');
    }

    public function showResetPasswordForm(Request $request, string $token)
    {
        $email = (string) $request->query('email', '');

        if ($email === '') {
            return redirect()->route('password.request')->with('error', 'Enlace de recuperación inválido.');
        }

        return view('login.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    // Funciones
    public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/profile')->with('login', 'Se inició correctamente la sesión');
        }

        return redirect('/')->with('error', 'Credenciales incorrectas');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'username'  => 'required|string|max:255|alpha_dash|unique:users,username',
            'name'      => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:8',
        ]);

        $user = User::create([
            'username'  => $validated['username'],
            'name'      => $validated['name'],
            'last_name' => $validated['last_name'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/profile')->with('success', '¡Cuenta creada con éxito!');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);
        $status = Password::sendResetLink($request->only('email'));
        if ($status === Password::RESET_THROTTLED) 
            return back()->withInput($request->only('email'))->with('error', 'Espera un momento antes de solicitar otro enlace.');
        if ($status === Password::RESET_LINK_SENT || $status === Password::INVALID_USER)
            return back()->with('status', 'Si el correo existe, te enviamos un enlace para restablecer tu contraseña.');
        return back()->withInput($request->only('email'))->with('error', 'No se pudo enviar el enlace de recuperación.');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );
        if ($status === Password::PASSWORD_RESET) 
            return redirect()->route('login')->with('success', 'Contraseña actualizada correctamente. Ahora puedes iniciar sesión.');
        if ($status === Password::INVALID_TOKEN) 
            return back()->withInput($request->only('email'))->with('error', 'El enlace de recuperación es inválido o ya expiró.');
        if ($status === Password::INVALID_USER) 
            return back()->withInput($request->only('email'))->with('error', 'No se encontró una cuenta asociada a ese correo.');
        return back()->withInput($request->only('email'))->with('error', 'No se pudo restablecer la contraseña.');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
