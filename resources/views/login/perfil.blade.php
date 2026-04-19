<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi perfil</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
</head>
<body>
    @php
        $user = auth()->user();
    @endphp

    <div class="wrapper">
        <div class="bg-animate" id="bg-animate"></div>
        <div class="curved" id="curved"></div>

        <div class="form-wrapper sign-in">
            <form>
                <h2>Mi perfil</h2>

                @if (session('login'))
                    <div class="alert-message alert-success">{{ session('login') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert-message alert-error">{{ session('error') }}</div>
                @endif

                <div class="input-box">
                    <input type="text" value="{{ $user->id }}" readonly required>
                    <label style="top: -5px;">ID</label>
                </div>

                <div class="input-box">
                    <input type="text" value="{{ $user->username }}" readonly required>
                    <label style="top: -5px;">Usuario</label>
                </div>

                <div class="input-box">
                    <input type="text" value="{{ $user->name }}" readonly required>
                    <label style="top: -5px;">Nombre</label>
                </div>

                <div class="input-box">
                    <input type="text" value="{{ $user->last_name }}" readonly required>
                    <label style="top: -5px;">Apellido</label>
                </div>

                <div class="input-box">
                    <input type="email" value="{{ $user->email }}" readonly required>
                    <label style="top: -5px;">Email</label>
                </div>

                <div class="input-box">
                    <input type="text" value="{{ $user->email_verified_at ? $user->email_verified_at->format('Y-m-d H:i') : 'No verificado' }}" readonly required>
                    <label style="top: -5px;">Email verificado</label>
                </div>

                <div class="input-box">
                    <input type="text" value="{{ $user->created_at?->format('Y-m-d H:i') }}" readonly required>
                    <label style="top: -5px;">Creado</label>
                </div>

                <div class="input-box">
                    <input type="text" value="{{ $user->updated_at?->format('Y-m-d H:i') }}" readonly required>
                    <label style="top: -5px;">Actualizado</label>
                </div>

                <a href="{{ route('logout') }}">
                    <button type="button">Cerrar sesión</button>
                </a>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>