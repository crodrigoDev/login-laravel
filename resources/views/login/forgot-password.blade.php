<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="wrapper">
        <div class="bg-animate" id="bg-animate"></div>
        <div class="curved" id="curved"></div>

        <div class="form-wrapper sign-in">
            <form action="{{ route('password.email') }}" method="post">
                @csrf
                <h2>Recuperar contraseña</h2>

                @if (session('status'))
                    <div class="alert-message alert-success">{{ session('status') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert-message alert-error">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert-message alert-error">{{ $errors->first() }}</div>
                @endif

                <p class="helper-text">Ingresa tu correo y te enviaremos un enlace para restablecer tu contraseña.</p>

                <div class="input-box">
                    <input type="email" name="email" value="{{ old('email') }}" required>
                    <label>Email</label>
                </div>

                <button type="submit">Enviar enlace</button>
                <div class="sign-link">
                    <p>Volver al inicio de sesión <a href="{{ route('login') }}">Ir al login</a></p>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
