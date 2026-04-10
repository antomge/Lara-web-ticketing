<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StackTicket — Ticket #{{ $ticket->id }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style-ticket.css') }}">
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
                <li><a class="sidebar__link" href="{{ route('projects') }}"><i class="icon"></i><span>Projects</span></a></li>
                <li><a class="sidebar__link sidebar__link--active" href="{{ route('tickets') }}"><i class="icon"></i><span>Tickets</span></a></li>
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
            <h1 class="page__title">Ticket #{{ $ticket->id }}</h1>
            <div class="page__cta">
                <a class="btn btn--primary" href="{{ route('tickets') }}">Retour</a>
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

        <div class="ticket-detail-layout">

            {{-- ============================================================
                 SECTION 1 : Résumé des heures (calculs automatiques)
                 ============================================================ --}}
            <section class="tickets-table-container">
                <h2>Gestion du temps</h2>

                <ul class="ticket-info-list">
                    <li>
                        <strong>Heures estimées :</strong>
                        {{ $ticket->estimated_hours !== null ? $ticket->estimated_hours . 'h' : 'Non renseigné' }}
                    </li>

                    <li>
                        <strong>Heures passées :</strong>
                        {{ $ticket->spent_hours }}h
                    </li>

                    <li>
                        <strong>Heures restantes :</strong>
                        {{--
                            On utilise l'accessor getRemainingHoursAttribute()
                            défini dans le modèle Ticket.
                            Laravel le rend accessible via $ticket->remaining_hours
                        --}}
                        @if ($ticket->remaining_hours !== null)
                            @if ($ticket->remaining_hours < 0)
                                <span style="color: red;">{{ $ticket->remaining_hours }}h (dépassement !)</span>
                            @else
                                {{ $ticket->remaining_hours }}h
                            @endif
                        @else
                            Non calculable (pas d'estimation)
                        @endif
                    </li>

                    <li>
                        <strong>Heures à facturer :</strong>
                        {{--
                            L'accessor getBillableHoursAttribute() retourne
                            spent_hours si type = "facturable", sinon 0.
                        --}}
                        {{ $ticket->billable_hours }}h
                        @if ($ticket->type === 'inclus')
                            <em>(ticket inclus dans le forfait)</em>
                        @endif
                    </li>
                </ul>
            </section>

            {{-- ============================================================
                 SECTION 2 : Formulaire de modification du ticket
                 ============================================================
                 On utilise @method('PUT') car les formulaires HTML ne
                 supportent que GET et POST. Laravel intercepte ce champ
                 caché pour router vers la méthode update().
            --}}
            <section class="tickets-table-container">
                <h2>Modifier le ticket</h2>

                <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label class="field__label" for="title">Titre</label>
                        <input
                            id="title"
                            name="title"
                            class="field__input"
                            type="text"
                            value="{{ old('title', $ticket->title) }}"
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
                        >{{ old('description', $ticket->description) }}</textarea>
                    </div>

                    <div class="field">
                        <label class="field__label" for="status">Statut</label>
                        <select id="status" name="status" class="field__input">
                            <option value="Ouvert"   @selected(old('status', $ticket->status) === 'Ouvert')>Ouvert</option>
                            <option value="En cours" @selected(old('status', $ticket->status) === 'En cours')>En cours</option>
                            <option value="Fermé"    @selected(old('status', $ticket->status) === 'Fermé')>Fermé</option>
                        </select>
                    </div>

                    <div class="field">
                        <label class="field__label" for="priority">Priorité</label>
                        <select id="priority" name="priority" class="field__input">
                            <option value="Faible"  @selected(old('priority', $ticket->priority) === 'Faible')>Faible</option>
                            <option value="Moyenne" @selected(old('priority', $ticket->priority) === 'Moyenne')>Moyenne</option>
                            <option value="Haute"   @selected(old('priority', $ticket->priority) === 'Haute')>Haute</option>
                            <option value="Urgente" @selected(old('priority', $ticket->priority) === 'Urgente')>Urgente</option>
                        </select>
                    </div>

                    <div class="field">
                        <label class="field__label" for="type">Type</label>
                        <select id="type" name="type" class="field__input">
                            <option value="inclus"     @selected(old('type', $ticket->type) === 'inclus')>Inclus</option>
                            <option value="facturable" @selected(old('type', $ticket->type) === 'facturable')>Facturable</option>
                        </select>
                    </div>

                    <div class="field">
                        <label class="field__label" for="estimated_hours">Heures estimées</label>
                        <input
                            id="estimated_hours"
                            name="estimated_hours"
                            class="field__input"
                            type="number"
                            step="0.5"
                            min="0"
                            placeholder="Ex: 8"
                            value="{{ old('estimated_hours', $ticket->estimated_hours) }}"
                        >
                    </div>

                    <div class="field">
                        <label class="field__label" for="spent_hours">Heures passées</label>
                        <input
                            id="spent_hours"
                            name="spent_hours"
                            class="field__input"
                            type="number"
                            step="0.5"
                            min="0"
                            value="{{ old('spent_hours', $ticket->spent_hours) }}"
                            required
                        >
                    </div>

                    <button class="btn btn--primary" type="submit">Enregistrer les modifications</button>
                </form>
            </section>

            {{-- ============================================================
                 SECTION 3 : Suppression du ticket
                 ============================================================ --}}
            <section class="tickets-table-container">
                <h2>Zone dangereuse</h2>
                <p>Cette action est irréversible.</p>

                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn--primary" type="submit"
                        onclick="return confirm('Supprimer définitivement ce ticket ?')">
                        Supprimer le ticket
                    </button>
                </form>
            </section>

        </div>
    </main>
</body>

</html>
