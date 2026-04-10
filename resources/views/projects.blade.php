<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StackTicket — Mes Projets</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style-error.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style-projects.css') }}">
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
            <form class="topbar__search" action="{{ route('projects') }}" method="get" role="search">
                <input class="topbar__searchInput" type="search" name="q" placeholder="Rechercher un projet..." aria-label="Rechercher" value="{{ request('q') }}">
                <button class="topbar__searchBtn" type="submit" aria-label="Lancer la recherche">🔎</button>
            </form>

            <a class="topbar__profile" href="{{ route('profile') }}" aria-label="Profil">
                <img class="topbar__profileImg" src="{{ asset('img/profile-circle-svgrepo-com.svg') }}" alt="Profile">
            </a>
        </div>
    </header>

    <main class="page">
        <div class="page__subTopbar">
            <h1 class="page__title">Mes Projets</h1>

            <div class="page__cta">
                <span class="page__ctaLabel">Nouveau Projet</span>
                <button class="btn btn--icon" id="openProjectModalBtn" type="button" aria-haspopup="dialog">+</button>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="project-filters">
            <a class="filter-btn @if (request('status', 'all') === 'all') active @endif" href="{{ route('projects', array_filter(['q' => request('q'), 'status' => 'all'])) }}">Tous</a>
            <a class="filter-btn @if (request('status') === 'En cours') active @endif" href="{{ route('projects', array_filter(['q' => request('q'), 'status' => 'En cours'])) }}">En cours</a>
            <a class="filter-btn @if (request('status') === 'Terminé') active @endif" href="{{ route('projects', array_filter(['q' => request('q'), 'status' => 'Terminé'])) }}">Terminés</a>
            <a class="filter-btn @if (request('status') === 'En pause') active @endif" href="{{ route('projects', array_filter(['q' => request('q'), 'status' => 'En pause'])) }}">En pause</a>
        </div>

        <div class="projects-grid">
            @forelse ($projects as $project)
                @php
                    $statusClass = 'status-active';
                    if ($project->status === 'En pause') {
                        $statusClass = 'status-paused';
                    } elseif ($project->status === 'Terminé') {
                        $statusClass = 'status-done';
                    }
                @endphp

                <article class="project-card">
                    <div class="project-header">
                        <div class="project-icon" style="background: #e3f2fd; color: #1976d2;">🚀</div>
                        <span class="status-badge {{ $statusClass }}">{{ $project->status }}</span>
                    </div>

                    <h3 class="project-title">{{ $project->name }}</h3>
                    <p class="project-desc">{{ $project->description }}</p>

                    <div class="project-meta">
                        <div class="project-progress">
                            <div class="progress-info">
                                <span>Créé le</span>
                                <span>{{ $project->created_at->format('d/m/Y') }}</span>
                            </div>
                            <div class="progress-bar-bg">
                                <div class="progress-bar-fill" style="width: 40%; background: var(--accent);"></div>
                            </div>
                        </div>

                        <div class="project-footer">
                            <div class="team-avatars">
                                <div class="avatar" style="background: #ff6b6b;">H</div>
                                <div class="avatar" style="background: #4ecdc4;">M</div>
                                <div class="avatar-count">+2</div>
                            </div>
                            <span class="view-more">
                                <a class="view-more-link" href="{{ route('projects.show', $project) }}">voir plus</a>
                            </span>
                            <span class="date-tag">{{ $project->status }}</span>
                        </div>
                    </div>
                </article>
            @empty
                <p>Aucun projet pour le moment.</p>
            @endforelse

            <article class="project-card project-card--new">
                <div class="new-project-content">
                    <span class="plus-icon">+</span>
                    <h3>Créer un nouveau projet</h3>
                </div>
            </article>
        </div>

        <div style="margin-top: 20px;">
            {{ $projects->links() }}
        </div>
    </main>

    <div class="modal" id="projectModal" role="dialog" aria-modal="true" aria-labelledby="projectModalTitle">
        <div class="modal__content">
            <div class="modal__header">
                <h2 id="projectModalTitle">Nouveau Projet</h2>
                <button class="modal__close" type="button" aria-label="Fermer">×</button>
            </div>

            <form id="addProjectForm" method="post" action="{{ route('projects.store') }}">
                @csrf

                <div class="field">
                    <label class="field__label" for="ProjectSubject">Nom du projet</label>
                    <input id="ProjectSubject" name="name" type="text" class="field__input" placeholder="Ex: Refonte Site Web" value="{{ old('name') }}">
                    <div id="error-ProjectSubject" class="error-text titanic">Merci de saisir un nom</div>
                </div>

                <div class="field">
                    <label class="field__label" for="ProjectDesc">Description</label>
                    <textarea id="ProjectDesc" name="description" class="field__input" rows="3">{{ old('description') }}</textarea>
                    <div id="error-ProjectDesc" class="error-text titanic">Merci de saisir une description</div>
                </div>

                <div class="field">
                    <label class="field__label" for="projectStatus">Statut</label>
                    <select id="projectStatus" name="status" class="field__input">
                        <option value="En cours" @selected(old('status') === 'En cours' || old('status') === null)>En cours</option>
                        <option value="En pause" @selected(old('status') === 'En pause')>En pause</option>
                        <option value="Terminé" @selected(old('status') === 'Terminé')>Terminé</option>
                    </select>
                </div>

                <button class="btn btn--primary" type="submit">Créer</button>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/script-project.js') }}"></script>
</body>

</html>
