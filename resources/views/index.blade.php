

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <link rel="stylesheet" href="{{ asset('css/style-error.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style-index.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap"
        rel="stylesheet">


    <title>Ticketing App</title>

</head>

<body>

    @if (session('success'))
        <div class="alert alert-success" style="margin: 16px auto; max-width: 400px; padding: 12px; background: #d4edda; color: #155724; border-radius: 6px; text-align:center;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->has('email'))
        <div class="alert alert-error" style="margin: 16px auto; max-width: 400px; padding: 12px; background: #f8d7da; color: #721c24; border-radius: 6px; text-align:center;">
            {{ $errors->first('email') }}
        </div>
    @endif

    <div class="login-container">
        <h2 class="connexion">Connexion</h2>
        <form id="submitform" method="post" action="{{ route('login.submit') }}">
            @csrf

            <label for="email" class="input-name">
                <input type="email" id="email" name="email" class="input-rectangle" placeholder="Email" value="{{ old('email') }}">
                <div id="error-email" class="error-text titanic">Merci de saisir une email valide</div>
            </label>
            <label for="password" class="input-name">
                <input type="password" id="password" name="password" class="input-rectangle" placeholder="Password">
                <div id="error-password" class="error-text titanic">Merci de saisir un mot de passe valide</div>
            </label>
            <div class="pos-button">

                <button type="submit" class="button-submit"><b>Connexion</b></button>

            </div>
            <p class="signup-link">Don't have an account? <a href="{{ route('inscription') }}"><b>Sign up</b></a></p>
        </form>
    </div>

    

    <script src="{{asset('js/script-index.js')}}"></script>
</body>


</html>