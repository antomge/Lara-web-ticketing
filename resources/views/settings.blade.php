<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - Dashboard</title>
    <!-- On charge le CSS principal du dashboard pour la DA -->
    <link rel="stylesheet" href="{{ asset('css/style-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style-settings.css') }}">
    <!-- Font (reprise du dashboard) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=SN+Pro:wght@400;500;700&display=swap">
</head>

<body>

    <header class="app-header">
        <!-- Sidebar -->
        <nav class="sidebar" aria-label="Main navigation">
            <a class="sidebar__logo" href="{{route('dashboard')}}">
                <span class="sidebar__logoIcon"></span>
                <span class="sidebar__logoText">StackTicket</span>
            </a>

            <p class="sidebar__sectionTitle">Manage</p>
            <ul class="sidebar__links">
                <li><a class="sidebar__link" href="{{route('dashboard')}}"><i
                            class="icon"></i><span>Dashboard</span></a></li>
                <li><a class="sidebar__link" href="{{route('projects')}}"><i class="icon"></i><span>Projects</span></a></li>
                <li><a class="sidebar__link" href="{{route('tickets')}}"><i class="icon"></i><span>Tickets</span></a></li>
                <li><a class="sidebar__link sidebar__link--active" href="{{route('settings')}}"><i class="icon"></i><span>Settings</span></a></li>
            </ul>
        </nav>

        <!-- Topbar -->
        <div class="topbar">
            <form class="topbar__search" action="search" method="get" role="search">
                <input class="topbar__searchInput" type="search" name="q" placeholder="Rechercher..."
                    aria-label="Rechercher" />
                <button class="topbar__searchBtn" type="submit" aria-label="Lancer la recherche">🔎</button>
            </form>

            <a class="topbar__profile" href="{{route('profile')}}" aria-label="Profil">
                <img class="topbar__profileImg" src="{{asset('img/profile-circle-svgrepo-com.svg')}}" alt="Profile" />
            </a>
        </div>
    </header>

    <!-- CONTENU PRINCIPAL -->
    <main class="page">

        <div class="page__subTopbar">
            <h1 class="page__title">Paramètres</h1>
            <div class="page__cta">
                <!-- Bouton de sauvegarde global si besoin -->
                <button class="btn btn--primary">Enregistrer tout</button>
            </div>
        </div>

        <!-- Grille des paramètres -->
        <div class="grid grid--2 settings-grid">

            <!-- CARTE 1: PROFIL -->
            <div class="card">
                <h2 class="card__title">Mon Profil</h2>

                <div class="settings-avatar-section">
                    <img src="assets/profile-circle-svgrepo-com.svg" alt="Avatar actuel" class="settings-avatar">
                    <div class="settings-avatar-actions">
                        <button class="btn btn--primary" style="padding: 8px 16px; font-size: 14px;">Changer</button>
                        <button class="btn" style="background: transparent; color: #888;">Supprimer</button>
                    </div>
                </div>

                <form action="" onsubmit="event.preventDefault()">
                    <div class="field">
                        <label class="field__label">Nom complet</label>
                        <input type="text" class="field__input" value="{{ $user->name }}">
                    </div>
                    <div class="field">
                        <label class="field__label">Email</label>
                        <input type="email" class="field__input" value="{{ $user->email }}">
                    </div>
                    <div class="field">
                        <label class="field__label">Bio</label>
                        <textarea class="field__input" style="min-height: 80px;">Étudiant en 3ème année...</textarea>
                    </div>
                </form>
            </div>

            <!-- COLONNE DE DROITE (SÉCURITÉ + PRÉFÉRENCES) -->
            <div class="settings-column">

                <!-- CARTE 2: SÉCURITÉ -->
                <div class="card">
                    <h2 class="card__title">Sécurité</h2>
                    <form action="">
                        <div class="field">
                            <label class="field__label">Ancien mot de passe</label>
                            <input type="password" class="field__input" placeholder="••••••••">
                        </div>
                        <div class="field">
                            <label class="field__label">Nouveau mot de passe</label>
                            <input type="password" class="field__input" placeholder="••••••••">
                        </div>
                        <div class="field">
                            <label class="field__label">Confirmer le mot de passe</label>
                            <input type="password" class="field__input" placeholder="••••••••">
                        </div>
                        <div style="text-align: right; margin-top: 10px;">
                            <button class="btn btn--primary" style="width: auto;">Mettre à jour</button>
                        </div>
                    </form>
                </div>

                <!-- CARTE 3: PRÉFÉRENCES -->
                <div class="card">
                    <h2 class="card__title">Préférences</h2>

                    <div class="setting-row">
                        <div class="setting-info">
                            <div class="setting-label">Notifications email</div>
                            <div class="setting-desc">Recevoir un email à chaque nouveau ticket</div>
                        </div>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span class="slider round"></span>
                        </label>
                    </div>

                    <div class="setting-row">
                        <div class="setting-info">
                            <div class="setting-label">Mode Sombre</div>
                            <div class="setting-desc">Activer le thème sombre (bêta)</div>
                        </div>
                        <label class="switch">
                            <input type="checkbox">
                            <span class="slider round"></span>
                        </label>
                    </div>
                </div>

            </div>
        </div>
    </main>

</body>

</html>