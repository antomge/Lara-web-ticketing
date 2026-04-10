// Modal
const modal   = document.getElementById('ticketModal');
const openBtn = document.getElementById('openTicketModalBtn');
const closeBtn = modal.querySelector('.modal__close');

function openModal()  { modal.classList.add('is-open'); }
function closeModal() { modal.classList.remove('is-open'); }

openBtn.addEventListener('click', openModal);
closeBtn.addEventListener('click', closeModal);
modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
window.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });


// Validation des champs
function check_ticketSubject() {
    const input = document.querySelector('#ticketSubject');
    const error = document.querySelector('#error-ticketSubject');
    const empty = input.value.trim().length === 0;
    error.classList.toggle('titanic', !empty);
    return empty ? 1 : 0;
}

function check_ticketDesc() {
    const input = document.querySelector('#ticketDesc');
    const error = document.querySelector('#error-ticketDesc');
    const empty = input.value.trim().length === 0;
    error.classList.toggle('titanic', !empty);
    return empty ? 1 : 0;
}


// Soumission du formulaire via l'API (sans rechargement de page)
const f     = document.querySelector('#addTicketForm');
const tbody = document.getElementById('ticketsTableBody');

f.addEventListener('submit', async function (event) {
    event.preventDefault();

    if (check_ticketSubject() + check_ticketDesc() > 0) return;

    const formData = new FormData(f);
    const csrfToken = formData.get('_token');

    try {
        const response = await fetch('/api/tickets', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                title:           formData.get('title'),
                description:     formData.get('description'),
                priority:        formData.get('priority'),
                type:            formData.get('type'),
                estimated_hours: formData.get('estimated_hours') || null,
            }),
        });

        if (!response.ok) throw new Error(`Erreur ${response.status}`);

        const ticket = await response.json();

        // Retire le message "Aucun ticket" s'il est affiché
        const emptyRow = tbody.querySelector('td[colspan]');
        if (emptyRow) emptyRow.closest('tr').remove();

        // Ajoute la nouvelle ligne en haut du tableau
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>#${ticket.id}</td>
            <td>${ticket.title}</td>
            <td>${ticket.description}</td>
            <td>${ticket.status}</td>
            <td>${ticket.priority}</td>
            <td>
                <a href="/tickets/${ticket.id}">Voir plus</a>
                <form method="POST" action="/tickets/${ticket.id}" style="display:inline">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        `;
        tbody.prepend(tr);

        f.reset();
        closeModal();

    } catch (error) {
        console.error('Erreur lors de la création du ticket :', error);
    }
});


// Filtre par statut
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('statusFilter').addEventListener('change', (e) => {
        const val = e.target.value.toLowerCase();
        tbody.querySelectorAll('tr').forEach(row => {
            if (!row.cells[3]) return;
            row.style.display = (val === 'all' || row.cells[3].textContent.trim().toLowerCase() === val) ? '' : 'none';
        });
    });
});

// Filtre par priorité
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('statusFilter1').addEventListener('change', (e) => {
        const val = e.target.value.toLowerCase();
        tbody.querySelectorAll('tr').forEach(row => {
            if (!row.cells[4]) return;
            row.style.display = (val === 'all' || row.cells[4].textContent.trim().toLowerCase() === val) ? '' : 'none';
        });
    });
});
