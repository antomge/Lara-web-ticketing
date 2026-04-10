# StackTicket

Application web de gestion de tickets et de projets, développée avec **Laravel 12** et **SQLite**.

---

## Fonctionnalités

- Inscription et connexion des utilisateurs
- Chaque utilisateur ne voit que **ses propres** tickets et projets
- Création, consultation, modification et suppression de tickets (CRUD complet)
- Création, consultation, modification et suppression de projets (CRUD complet)
- Gestion du temps sur les tickets (heures estimées / heures passées / heures restantes / heures facturables)
- Actualisation dynamique de la liste des tickets **sans rechargement de page** (fetch API REST)
- Filtres par statut et par priorité sur les tickets

---

## Stack technique

| Couche | Technologie |
|---|---|
| Framework PHP | Laravel 12 |
| Base de données | SQLite |
| Frontend | Blade + CSS + JavaScript vanilla |
| Authentification | Sessions Laravel (guard `web`) |

---

## Structure du projet

```
app/
├── Http/
│   └── Controllers/
│       ├── welcome.php          # Connexion (Auth::attempt)
│       ├── inscription.php      # Création de compte
│       ├── dashboard.php        # Page d'accueil avec statistiques
│       ├── tickets.php          # CRUD tickets (vues Blade)
│       ├── projects.php         # CRUD projets (vues Blade)
│       ├── profile.php          # Page profil
│       ├── settings.php         # Page paramètres
│       └── Api/
│           └── TicketsApiController.php  # Endpoint JSON GET /api/tickets
├── Models/
│   ├── User.php                 # Utilisateur (Authenticatable)
│   ├── Ticket.php               # Ticket avec accessors (remaining_hours, billable_hours)
│   └── Project.php              # Projet

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2026_03_18_080740_table_tickets.php        # Table tickets
│   ├── 2026_03_23_163419_table_projects.php       # Table projects
│   └── 2026_04_09_000001_add_hours_to_tickets.php # Colonnes estimated_hours / spent_hours
└── database.sqlite              # Fichier de base de données

routes/
├── web.php                      # Routes HTML (protégées par middleware auth)
└── api.php                      # Routes JSON (GET /api/tickets)

resources/views/                 # Templates Blade
public/
├── css/                         # Feuilles de style
└── js/
    └── script-ticket.js         # Logique JS (modal, filtres, fetch API)
```

---

## Modèles de données

### User
| Colonne | Type | Description |
|---|---|---|
| `id` | integer | Clé primaire |
| `name` | string | Prénom + Nom |
| `email` | string | Email unique |
| `password` | string | Mot de passe hashé (bcrypt) |

### Ticket
| Colonne | Type | Description |
|---|---|---|
| `id` | integer | Clé primaire |
| `title` | string | Sujet du ticket |
| `description` | text | Détail du ticket |
| `status` | enum | `Ouvert` / `En cours` / `Fermé` |
| `priority` | enum | `Faible` / `Moyenne` / `Haute` / `Urgente` |
| `type` | enum | `inclus` / `facturable` |
| `estimated_hours` | float | Heures estimées (nullable) |
| `spent_hours` | float | Heures passées (défaut 0) |
| `created_by` | FK → users | Utilisateur créateur |
| `assigned_to` | FK → users | Utilisateur assigné (nullable) |

**Accessors calculés automatiquement par le modèle :**
- `remaining_hours` = `estimated_hours - spent_hours`
- `billable_hours` = `spent_hours` si type `facturable`, sinon `0`

### Project
| Colonne | Type | Description |
|---|---|---|
| `id` | integer | Clé primaire |
| `name` | string | Nom du projet |
| `description` | text | Description |
| `status` | enum | `En cours` / `En pause` / `Terminé` |
| `created_by` | FK → users | Utilisateur créateur |

---

## Routes

### Web (HTML)

| Méthode | URL | Description | Auth |
|---|---|---|---|
| GET | `/welcome` | Page de bienvenue | Non |
| GET | `/login` | Formulaire de connexion | Non |
| POST | `/login` | Traitement connexion | Non |
| GET | `/inscription` | Formulaire d'inscription | Non |
| POST | `/inscription` | Création de compte | Non |
| POST | `/logout` | Déconnexion | Oui |
| GET | `/` | Dashboard | Oui |
| GET | `/projects` | Liste des projets | Oui |
| POST | `/projects` | Créer un projet | Oui |
| GET | `/projects/{id}` | Détail d'un projet | Oui |
| PUT | `/projects/{id}` | Modifier un projet | Oui |
| DELETE | `/projects/{id}` | Supprimer un projet | Oui |
| GET | `/tickets` | Liste des tickets | Oui |
| POST | `/tickets` | Créer un ticket | Oui |
| GET | `/tickets/{id}` | Détail d'un ticket | Oui |
| PUT | `/tickets/{id}` | Modifier un ticket | Oui |
| DELETE | `/tickets/{id}` | Supprimer un ticket | Oui |
| GET | `/profile` | Page profil | Oui |
| GET | `/settings` | Page paramètres | Oui |

### API (JSON)

| Méthode | URL | Description |
|---|---|---|
| GET | `/api/tickets` | Liste des tickets de l'utilisateur connecté au format JSON |

Paramètres optionnels : `?q=` (recherche textuelle), `?status=`, `?priority=`

---

## Installation

```bash
# 1. Cloner le projet et installer les dépendances
composer install
npm install

# 2. Créer le fichier d'environnement
cp .env.example .env
php artisan key:generate

# 3. Configurer la base de données dans .env
DB_CONNECTION=sqlite
DB_DATABASE=/chemin/absolu/vers/database/database.sqlite

# 4. Créer le fichier SQLite et lancer les migrations
touch database/database.sqlite
php artisan migrate

# 5. Compiler les assets et démarrer le serveur
npm run build
php artisan serve
```

L'application est accessible sur `http://localhost:8000`.

---

## Sécurité

- Les mots de passe sont hashés avec **bcrypt** via `Hash::make()`
- La session est régénérée après connexion pour prévenir la fixation de session
- Toutes les routes sensibles sont protégées par le middleware `auth`
- La protection **CSRF** est activée sur tous les formulaires (`@csrf`)
- Les champs exposés par l'API sont sélectionnés manuellement (pas d'exposition du modèle brut)
- L'isolation des données par utilisateur est assurée côté serveur via `where('created_by', Auth::id())`
