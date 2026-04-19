<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <div class="bg-animate" id="bg-animate"></div>
        <div class="curved" id="curved"></div>

        <div class="form-wrapper sign-in">
            <form action="/login" method="post">
                @csrf
                @if (session('success'))
                    <div>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif
                @if (session('error'))
                    <div>
                        <p>{{ session('error') }}</p>
                    </div>
                    
                @endif
                <h2>Sign In</h2>
                <div class="input-box">
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <input type="password" name="password" required>
                    <label>Contraseña</label>
                </div>
                <div class="forgot-pass">
                    <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                </div>
                <button type="submit">Iniciar Sesión</button>
                <div class="sign-link">
                    <p>No tienes cuenta? <a href="#" onclick="activarSignUp()">Regístrate</a></p>
                </div>
                <div class="social-platform">
                    <p>O inicia sesión con</p>
                    <div class="social-icons">
                        <a href="/auth/google/redirect"><i class="fa-brands fa-google"></i></a>
                    </div>
                </div>
            </form>
        </div>

        <div class="form-wrapper sign-up">
            <form action="/register" method="post">
                @csrf
                <h2>Regístrate</h2>
                <div class="input-box">
                    <input type="text" name="username" required>
                    <label>Usuario</label>
                </div>
                <div class="input-box">
                    <input type="text" name="name" required>
                    <label>Nombre</label>
                </div>
                <div class="input-box">
                    <input type="text" name="last_name" required>
                    <label>Apellido</label>
                </div>
                <div class="input-box">
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <input type="password" name="password" required>
                    <label>Contraseña</label>
                </div>
                <button type="submit">Registrar</button>
                <div class="sign-link">
                    <p>Ya tienes cuenta? <a href="#" onclick="activarSignIn()">Inicia sesión</a></p>
                </div>
            </form>
        </div>
    </div>

    <div class="colors">
        <span onclick="changeColor('#77dd77')" class="color" style="--clr:#77dd77;"></span>
        <span onclick="changeColor('#f67599')" class="color" style="--clr:#f67599;"></span>
        <span onclick="changeColor('#976ed7')" class="color active" style="--clr:#976ed7;"></span>
        <span onclick="changeColor('#1db9c3')" class="color" style="--clr:#1db9c3;"></span>
        <span onclick="changeColor('#ffb347')" class="color" style="--clr:#ffb347;"></span>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>