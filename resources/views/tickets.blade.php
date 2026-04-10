<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StackTicket — Tickets</title>

    <!-- Polices Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">

    <!-- Styles partagés (sidebar, topbar, base) -->
    <link rel="stylesheet" href="{{asset('css/style-dashboard.css')}}">
    <link rel="stylesheet" href="{{asset('css/style-ticket.css')}}">
    <link rel="stylesheet" href="{{asset('css/style-error.css')}}">
</head>

<body>
    <header class="app-header">
        <nav class="sidebar" aria-label="Main navigation">
            <a class="sidebar__logo" href="{{route('dashboard')}}">
                <span class="sidebar__logoIcon"></span>
                <span class="sidebar__logoText">StackTicket</span>
            </a>

            <p class="sidebar__sectionTitle">Manage</p>
            <ul class="sidebar__links">
                <li><a class="sidebar__link" href="{{route('dashboard')}}"><i class="icon"></i><span>Dashboard</span></a></li>
                <li><a class="sidebar__link" href="{{route('projects')}}"><i class="icon"></i><span>Projects</span></a></li>
                <li><a class="sidebar__link sidebar__link--active" href="{{route('tickets')}}"><i class="icon"></i><span>Tickets</span></a></li>
                <li><a class="sidebar__link" href="{{route('settings')}}"><i class="icon"></i><span>Settings</span></a></li>
            </ul>
        </nav>

        <div class="topbar">
            <form class="topbar__search" action="{{ route('tickets') }}" method="get" role="search">
                <input class="topbar__searchInput" type="search" name="q" placeholder="Rechercher un ticket..." aria-label="Rechercher" value="{{ request('q') }}">
                <button class="topbar__searchBtn" type="submit" aria-label="Lancer la recherche">🔎</button>
            </form>

            <a class="topbar__profile" href="{{route('profile')}}" aria-label="Profil">
                <img class="topbar__profileImg" src="{{asset('img/profile-circle-svgrepo-com.svg')}}" alt="Profile">
            </a>
        </div>
    </header>

    <main class="page">
        <div class="page__subTopbar">
            <h1 class="page__title">Tous mes Tickets</h1>

            <div class="page__cta">
                <span class="page__ctaLabel">New Ticket</span>
                <button class="btn btn--icon" id="openTicketModalBtn" type="button" aria-haspopup="dialog">+</button>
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

        <section class="tickets-table-container">
            <div class="filter-container">
                <label for="statusFilter">Filtrer par statut :</label>
                <select id="statusFilter">
                    <option value="all">Tous</option>
                    <option value="Ouvert">Ouvert</option>
                    <option value="En cours">En cours</option>
                    <option value="Fermé">Fermé</option>
                </select>
                <label for="statusFilter1">Filtrer par Priorité :</label>
                <select id="statusFilter1">
                    <option value="all">Tous</option>
                    <option value="Faible">Faible</option>
                    <option value="Moyenne">Moyenne</option>
                    <option value="Haute">Haute</option>
                    <option value="Urgente">Urgente</option>
                </select>

            </div>

            <table class="tickets-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Statut</th>
                        <th>Priorité</th>
                        <th>Action</th>
                    </tr>
                </thead>
                {{-- id="ticketsTableBody" → le JavaScript cible ce tbody pour le remplacer --}}
                <tbody id="ticketsTableBody">
                    @forelse ($tickets as $ticket)
                        <tr>
                            <td>#{{ $ticket->id }}</td>
                            <td>{{ $ticket->title }}</td>
                            <td>{{ $ticket->description }}</td>
                            <td>{{ $ticket->status }}</td>
                            <td>{{ $ticket->priority }}</td>
                            <td>
                                <a href="{{ route('tickets.show', $ticket) }}">Voir plus</a>
                                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Aucun ticket pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

    </main>

    <div class="modal" id="ticketModal" role="dialog" aria-modal="true" aria-labelledby="ticketModalTitle">
        <div class="modal__content">
            <div class="modal__header">
                <h2 id="ticketModalTitle">Nouveau Ticket</h2>
                <button class="modal__close" type="button" aria-label="Fermer">×</button>
            </div>

            <form id="addTicketForm" method="post" action="{{ route('tickets.store') }}">
                @csrf

                <div class="field">
                    <label class="field__label" for="ticketSubject">Sujet du ticket</label>
                    <input id="ticketSubject" name="title" class="field__input" type="text" placeholder="Ex: Problème de connexion..." value="{{ old('title') }}">
                    <div id="error-ticketSubject" class="error-text titanic">Merci de saisir un sujet</div>
                </div>

                <div class="field">
                    <label class="field__label" for="ticketDesc">Description</label>
                    <textarea id="ticketDesc" name="description" class="field__input" rows="4" placeholder="Détaillez votre demande...">{{ old('description') }}</textarea>
                    <div id="error-ticketDesc" class="error-text titanic">Merci de saisir une description</div>
                </div>

                <div class="field">
                    <label class="field__label" for="ticketPriority">Priorité</label>
                    <select id="ticketPriority" name="priority" class="field__input">
                        <option value="Faible" @selected(old('priority') === 'Faible')>Faible</option>
                        <option value="Moyenne" @selected(old('priority') === 'Moyenne' || old('priority') === null)>Moyenne</option>
                        <option value="Haute" @selected(old('priority') === 'Haute')>Haute</option>
                        <option value="Urgente" @selected(old('priority') === 'Urgente')>Urgente</option>
                    </select>
                </div>

                <div class="field">
                    <label class="field__label" for="ticketType">Type</label>
                    <select id="ticketType" name="type" class="field__input">
                        <option value="inclus" @selected(old('type') === 'inclus' || old('type') === null)>Inclus</option>
                        <option value="facturable" @selected(old('type') === 'facturable')>Facturable</option>
                    </select>
                </div>

                <div class="field">
                    <label class="field__label" for="ticketEstimatedHours">Heures estimées (optionnel)</label>
                    <input id="ticketEstimatedHours" name="estimated_hours" class="field__input" type="number" step="0.5" min="0" placeholder="Ex: 8" value="{{ old('estimated_hours') }}">
                </div>

                <button class="btn btn--primary" type="submit">Créer le ticket</button>
            </form>
        </div>
    </div>


    <script src="{{asset('js/script-ticket.js')}}"></script>
</body>

</html>
