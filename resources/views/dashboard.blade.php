<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>StackTicket — Dashboard</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet" />

  <link rel="stylesheet" href="{{ asset('css/style-dashboard.css') }}">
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
        <li><a class="sidebar__link sidebar__link--active" href="{{ route('dashboard') }}"><i class="icon"></i><span>Dashboard</span></a></li>
        <li><a class="sidebar__link" href="{{ route('projects') }}"><i class="icon"></i><span>Projects</span></a></li>
        <li><a class="sidebar__link" href="{{ route('tickets') }}"><i class="icon"></i><span>Tickets</span></a></li>
        <li><a class="sidebar__link" href="{{ route('settings') }}"><i class="icon"></i><span>Settings</span></a></li>
      </ul>
    </nav>

    <div class="topbar">
      <a class="topbar__profile" href="{{ route('profile') }}" aria-label="Profil">
        <img class="topbar__profileImg" src="{{ asset('img/profile-circle-svgrepo-com.svg') }}" alt="Profile" />
      </a>
    </div>
  </header>

  <main class="page">
    <div class="page__subTopbar">
      {{-- $user->name contient le nom complet de l'utilisateur connecté --}}
      <h1 class="page__title">Welcome back, {{ $user->name }}</h1>

      <div class="page__cta">
        <span class="page__ctaLabel">New Ticket</span>
        <button class="btn btn--icon" id="openTicketModalBtn" type="button" aria-haspopup="dialog">+</button>
      </div>
    </div>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Stats en chiffres réels depuis la BDD --}}
    <section class="grid grid--3">
      <article class="card">
        <h3 class="card__title">Total Tickets</h3>
        <div class="card__number">{{ $totalTickets }}</div>
        <a class="card__link" href="{{ route('tickets') }}">Manage Tickets</a>
      </article>

      <article class="card">
        <h3 class="card__title">Total Projets</h3>
        <div class="card__number">{{ $totalProjects }}</div>
        <a class="card__link" href="{{ route('projects') }}">Manage Projects</a>
      </article>

      <article class="card">
        <h3 class="card__title">Ticket Status</h3>
        <div class="stat-group">
          {{--
            On calcule le pourcentage de chaque statut.
            Si $totalTickets = 0 on évite la division par zéro avec ternaire.
          --}}
          @php
            $pctOpen   = $totalTickets > 0 ? round($openTickets   / $totalTickets * 100) : 0;
            $pctInProg = $totalTickets > 0 ? round($inProgTickets  / $totalTickets * 100) : 0;
            $pctClosed = $totalTickets > 0 ? round($closedTickets  / $totalTickets * 100) : 0;
          @endphp

          <div class="stat-item">
            <div class="stat-info">
              <span class="stat-label">Ouverts</span>
              <span class="stat-percent">{{ $pctOpen }}%</span>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" style="width: {{ $pctOpen }}%; background-color: var(--accent);"></div>
            </div>
          </div>

          <div class="stat-item">
            <div class="stat-info">
              <span class="stat-label">En cours</span>
              <span class="stat-percent">{{ $pctInProg }}%</span>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" style="width: {{ $pctInProg }}%; background-color: #f1c40f;"></div>
            </div>
          </div>

          <div class="stat-item">
            <div class="stat-info">
              <span class="stat-label">Fermés</span>
              <span class="stat-percent">{{ $pctClosed }}%</span>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" style="width: {{ $pctClosed }}%; background-color: #27ae60;"></div>
            </div>
          </div>
        </div>
      </article>
    </section>

    {{-- Tickets récents de l'utilisateur --}}
    <section class="grid grid--2">
      <article class="card card--wide">
        <h3 class="card__title">Tickets récents</h3>
        <div class="list list--scroll">
          @forelse ($recentTickets as $ticket)
            <div class="recent-ticket-item">
              <a href="{{ route('tickets.show', $ticket) }}">
                #{{ $ticket->id }} — {{ $ticket->title }}
              </a>
              <span> — {{ $ticket->status }}</span>
            </div>
          @empty
            <p>Aucun ticket pour le moment.</p>
          @endforelse
        </div>
      </article>
    </section>
  </main>

  {{-- Modal: Nouveau Ticket --}}
  {{-- Le formulaire pointe maintenant vers la bonne route tickets.store --}}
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
          <input id="ticketSubject" name="title" class="field__input" type="text" placeholder="Ex: Problème de connexion...">
          <div id="error-ticketSubject" class="error-text titanic">Merci de saisir un sujet</div>
        </div>

        <div class="field">
          <label class="field__label" for="ticketDesc">Description</label>
          <textarea id="ticketDesc" name="description" class="field__input" rows="4" placeholder="Détaillez votre demande..."></textarea>
          <div id="error-ticketDesc" class="error-text titanic">Merci de saisir une description</div>
        </div>

        <div class="field">
          <label class="field__label" for="ticketPriority">Priorité</label>
          <select id="ticketPriority" name="priority" class="field__input">
            <option value="Faible">Faible</option>
            <option value="Moyenne" selected>Moyenne</option>
            <option value="Haute">Haute</option>
            <option value="Urgente">Urgente</option>
          </select>
        </div>

        <div class="field">
          <label class="field__label" for="ticketType">Type</label>
          <select id="ticketType" name="type" class="field__input">
            <option value="inclus">Inclus</option>
            <option value="facturable">Facturable</option>
          </select>
        </div>

        <button class="btn btn--primary" type="submit">Créer le ticket</button>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/script-ticket.js') }}"></script>
</body>
</html>
