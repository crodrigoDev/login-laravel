<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completar perfil</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <div class="bg-animate" id="bg-animate"></div>
        <div class="curved" id="curved"></div>

        <div class="form-wrapper sign-in">
            <form action="/auth/google/complete-profile" method="post">
                @csrf
                <h2>Completa tu perfil</h2>

                @if ($errors->any())
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="input-box">
                    <input type="text" name="username" value="{{ old('username') }}" required>
                    <label>Usuario</label>
                </div>
                <div class="input-box">
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    <label>Nombre</label>
                </div>
                <div class="input-box">
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required>
                    <label>Apellido</label>
                </div>
                <div class="input-box">
                    <input type="email" value="{{ $googleData['email'] }}" disabled>
                    <label style="top: -5px;">Email de Google</label>
                </div>

                <button type="submit">Guardar y continuar</button>
                <div class="sign-link">
                    <p>Se completara tu cuenta con Google</p>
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
