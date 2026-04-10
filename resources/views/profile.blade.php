<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StackTicket — Mon Profil</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style-profile.css') }}">
</head>

<body class="profile-page">

    <div class="topbar" style="left: 0;">
        <div class="topbar__left">
            <a href="{{ route('dashboard') }}" class="btn-back">← Retour au Dashboard</a>
        </div>
        <div class="topbar__logo">
            <span class="logo-text">StackTicket Profile</span>
        </div>
        <div class="topbar__profile">
            <img class="topbar__profileImg" src="{{ asset('img/profile-circle-svgrepo-com.svg') }}" alt="Profile">
        </div>
    </div>

    <main class="profile-container">

        {{-- Colonne gauche : carte identité --}}
        <aside class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar-wrapper">
                    <img src="{{ asset('img/profile-circle-svgrepo-com.svg') }}" alt="{{ $user->name }}" class="profile-avatar-big">
                </div>
                {{-- $user->name contient le prénom + nom enregistrés à l'inscription --}}
                <h1 class="profile-name">{{ $user->name }}</h1>
                <p class="profile-role">{{ $user->email }}</p>
            </div>

            <div class="profile-stats">
                <div class="stat-box">
                    <span class="stat-value">{{ $totalTickets }}</span>
                    <span class="stat-label">Tickets</span>
                </div>
                <div class="stat-box">
                    <span class="stat-value">{{ $totalProjects }}</span>
                    <span class="stat-label">Projets</span>
                </div>
            </div>

            <div class="profile-actions">
                {{-- Formulaire de déconnexion sécurisé (POST + CSRF) --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn--outline-danger">Déconnexion</button>
                </form>
            </div>
        </aside>

        {{-- Colonne droite : infos détaillées --}}
        <section class="profile-details">

            <div class="detail-card">
                <h2 class="detail-title">Informations Personnelles</h2>
                <form class="profile-form">
                    <div class="form-grid">
                        <div class="field">
                            <label class="field__label">Nom complet</label>
                            {{-- old() re-remplit le champ après erreur, sinon on prend $user->name --}}
                            <input type="text" class="field__input" value="{{ old('name', $user->name) }}" readonly>
                        </div>
                        <div class="field">
                            <label class="field__label">Email</label>
                            <input type="email" class="field__input" value="{{ old('email', $user->email) }}" readonly>
                        </div>
                        <div class="field">
                            <label class="field__label">Membre depuis</label>
                            {{-- created_at est un objet Carbon (dates Laravel), format() le formate --}}
                            <input type="text" class="field__input" value="{{ $user->created_at->format('d/m/Y') }}" readonly>
                        </div>
                    </div>
                </form>
            </div>

            <div class="detail-card">
                <h2 class="detail-title">Préférences</h2>
                <div class="preferences-list">
                    <div class="pref-item">
                        <div class="pref-info">
                            <span class="pref-name">Notifications Email</span>
                            <span class="pref-desc">Recevoir un mail à chaque nouveau ticket</span>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
            </div>

        </section>
    </main>

</body>
</html>
