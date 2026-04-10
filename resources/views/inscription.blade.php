
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/style-inscription.css')}}">
    <link rel="stylesheet" href="{{asset('css/style-error.css')}}">


    <title>Ticketing App</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap"
        rel="stylesheet">

</head>

<body>
    <div class="bonjour">Welcome</div>
    <div class="login-container">

        <h2 class="connexion">Sign Up</h2>
        <form id="submitform" method="post" action="{{ route('inscription.store') }}">
            @csrf
            <label for="firstname" class="input-name">
                <input type="text" id="name" name="firstname" class="input-rectangle" placeholder="First Name" value="{{ old('firstname') }}">
                <div id="error-name" class="error-text titanic">Merci de saisir un nom valide</div>
            </label>
            <label for="lastname" class="input-name">
                <input type="text" id="lastname" name="lastname" class="input-rectangle" placeholder="Last Name" value="{{ old('lastname') }}">
                <div id="error-name" class="error-text titanic">Merci de saisir un nom valide</div>
            </label>
            <label for="email" class="input-name">
                <input type="email" id="email" name="email" class="input-rectangle" placeholder="Email" value="{{ old('email') }}">
                <div id="error-email" class="error-text titanic">Merci de saisir une email valide</div>
            </label>
            <label for="password" class="input-name">
                <input type="password" id="password" name="password" class="input-rectangle" placeholder="Password">
                <div id="error-password" class="error-text titanic">Merci de saisir un mot de passe valide</div>
            </label>
            <label for="confirm-password" class="input-name">
                <input type="password" id="confirm-password" name="password_confirm" class="input-rectangle"
                    placeholder="Confirm Password">
                <div id="error-confirm-password" class="error-text titanic">Merci de confirmer votre mot de passe</div>
            </label>
            <div class="pos-button">

                <button type="submit" class="button-submit"><b>Sign Up</b></button>

            </div>
            <p class="signup-link">Have an account? <a href="{{route('welcome')}}"><b>Log in</b></a></p>
        </form>
    </div>

    <div id="success" class="toast titanic" role="status" aria-live="polite">
        <span class="toast-dot" aria-hidden="true"></span>
        Inscription réussie.
    </div>

    <script src="{{ asset('js/script-inscription.js') }}"></script>
</body>

</html>