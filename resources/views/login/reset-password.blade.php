<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer contraseña</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="wrapper">
        <div class="bg-animate" id="bg-animate"></div>
        <div class="curved" id="curved"></div>

        <div class="form-wrapper sign-in">
            <form action="{{ route('password.update') }}" method="post">
                @csrf
                <h2>Nueva contraseña</h2>

                @if (session('error'))
                    <div class="alert-message alert-error">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert-message alert-error">{{ $errors->first() }}</div>
                @endif

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="input-box">
                    <input type="email" name="email" value="{{ old('email', $email) }}" required>
                    <label>Email</label>
                </div>

                <div class="input-box">
                    <input type="password" name="password" required>
                    <label>Nueva contraseña</label>
                </div>

                <div class="input-box">
                    <input type="password" name="password_confirmation" required>
                    <label>Confirmar contraseña</label>
                </div>

                <button type="submit">Actualizar contraseña</button>
                <div class="sign-link">
                    <p>Volver al inicio de sesión <a href="{{ route('login') }}">Ir al login</a></p>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
