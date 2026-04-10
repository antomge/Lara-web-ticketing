// Simple script pour le modal (même logique que tickets)
const modal = document.getElementById('projectModal');
const openBtn = document.getElementById('openProjectModalBtn');
const closeBtn = modal ? modal.querySelector('.modal__close') : null;
const newCard = document.querySelector('.project-card--new');

function openModal() {
    if (!modal) return;
    modal.classList.add('is-open');
}

function closeModal() {
    if (!modal) return;
    modal.classList.remove('is-open');
}

if (openBtn) openBtn.addEventListener('click', openModal);
if (newCard) newCard.addEventListener('click', openModal);
if (closeBtn) closeBtn.addEventListener('click', closeModal);

if (modal) {
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
}

window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
});

function check_ProjectSubject() {
    const projectSubject = document.querySelector('#ProjectSubject');
    const projectSubjectError = document.querySelector('#error-ProjectSubject');

    if (!projectSubject || projectSubject.value === '') {
        if (projectSubjectError) projectSubjectError.classList.remove('titanic');
        return 1;
    }

    if (projectSubjectError) projectSubjectError.classList.add('titanic');
    return 0;
}

function check_ProjectDesc() {
    const projectDesc = document.querySelector('#ProjectDesc');
    const projectDescError = document.querySelector('#error-ProjectDesc');

    if (!projectDesc || projectDesc.value === '') {
        if (projectDescError) projectDescError.classList.remove('titanic');
        return 1;
    }

    if (projectDescError) projectDescError.classList.add('titanic');
    return 0;
}

const form = document.querySelector('#addProjectForm');
if (form) {
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        let nbErrors = 0;
        nbErrors += check_ProjectSubject();
        nbErrors += check_ProjectDesc();

        if (nbErrors === 0) {
            form.submit();
        }
    });
}
