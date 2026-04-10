<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StackTicket — Projet #{{ $project->id }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style-projects.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style-error.css') }}">
</head>

<body>
    <header class="app-header">
        <nav class="sidebar" aria-label="Main navigation">
            <a class="sidebar__logo" href="{{ route('dashboard') }}">
                <span class="sidebar__logoIcon"></span>
                <span class="sidebar__logoText">StackTicket</span>
            </a>

            <p class="sidebar__sectionTitle">Manage</p>
            <ul class="sidebar__links">
                <li><a class="sidebar__link" href="{{ route('dashboard') }}"><i class="icon"></i><span>Dashboard</span></a></li>
                <li><a class="sidebar__link sidebar__link--active" href="{{ route('projects') }}"><i class="icon"></i><span>Projects</span></a></li>
                <li><a class="sidebar__link" href="{{ route('tickets') }}"><i class="icon"></i><span>Tickets</span></a></li>
                <li><a class="sidebar__link" href="{{ route('settings') }}"><i class="icon"></i><span>Settings</span></a></li>
            </ul>
        </nav>

        <div class="topbar">
            <a class="topbar__profile" href="{{ route('profile') }}" aria-label="Profil">
                <img class="topbar__profileImg" src="{{ asset('img/profile-circle-svgrepo-com.svg') }}" alt="Profile">
            </a>
        </div>
    </header>

    <main class="page">
        <div class="page__subTopbar">
            <h1 class="page__title">Projet #{{ $project->id }}</h1>
            <div class="page__cta">
                <a class="btn btn--primary" href="{{ route('projects') }}">Retour</a>
            </div>
        </div>

        {{-- Message de succès après modification --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Erreurs de validation --}}
        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- ============================================================
             SECTION 1 : Formulaire de modification du projet
             ============================================================
             On utilise @method('PUT') car les formulaires HTML ne
             supportent que GET et POST. Laravel intercepte ce champ
             caché pour router vers la méthode update().
        --}}
        <section class="tickets-table-container">
            <h2>Modifier le projet</h2>

            <form method="POST" action="{{ route('projects.update', $project) }}">
                @csrf
                @method('PUT')

                <div class="field">
                    <label class="field__label" for="name">Nom du projet</label>
                    <input
                        id="name"
                        name="name"
                        class="field__input"
                        type="text"
                        value="{{ old('name', $project->name) }}"
                        required
                    >
                </div>

                <div class="field">
                    <label class="field__label" for="description">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        class="field__input"
                        rows="4"
                        required
                    >{{ old('description', $project->description) }}</textarea>
                </div>

                <div class="field">
                    <label class="field__label" for="status">Statut</label>
                    <select id="status" name="status" class="field__input">
                        <option value="En cours" @selected(old('status', $project->status) === 'En cours')>En cours</option>
                        <option value="En pause" @selected(old('status', $project->status) === 'En pause')>En pause</option>
                        <option value="Terminé"  @selected(old('status', $project->status) === 'Terminé')>Terminé</option>
                    </select>
                </div>

                <p><strong>Créé le :</strong> {{ $project->created_at->format('d/m/Y') }}</p>

                <button class="btn btn--primary" type="submit">Enregistrer les modifications</button>
            </form>
        </section>

        {{-- ============================================================
             SECTION 2 : Suppression du projet
             ============================================================ --}}
        <section class="tickets-table-container">
            <h2>Zone dangereuse</h2>
            <p>Cette action est irréversible.</p>

            <form method="POST" action="{{ route('projects.destroy', $project) }}">
                @csrf
                @method('DELETE')
                <button class="btn btn--primary" type="submit"
                    onclick="return confirm('Supprimer définitivement ce projet ?')">
                    Supprimer le projet
                </button>
            </form>
        </section>
    </main>
</body>

</html>
