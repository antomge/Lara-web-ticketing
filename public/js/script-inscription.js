console.log("je suis dans script.js");

function check_name() {
    const name = document.querySelector('#name');
    const name_error = document.querySelector('#error-name'); // Définir la variable ici pour qu'elle soit accessible partout

    if(name.value == "") {
        if(name_error) name_error.classList.remove('titanic');
        return 1;
    } else {
        if(name_error) name_error.classList.add('titanic');
        return 0;
    } 
} 

function check_email() {
    const email = document.querySelector('#email');
    const email_error = document.querySelector('#error-email'); // Définir la variable ici pour qu'elle soit accessible partout

    if(email.value == "") {
        if(email_error) email_error.classList.remove('titanic');
        return 1;
    } else {
        if(email_error) email_error.classList.add('titanic');
        return 0;
    } 
} 
function check_password() {
    const password = document.querySelector('#password');
    const password_error = document.querySelector('#error-password'); // Définir la variable ici pour qu'elle soit accessible partout

    if(password.value == "") {
        if(password_error) password_error.classList.remove('titanic');
        return 1;
    } else {
        if(password_error) password_error.classList.add('titanic');
        return 0;
    } 
} 
function check_comfirm_password() {
    const confirm_password = document.querySelector('#confirm-password');
    const confirm_password_error = document.querySelector('#error-confirm-password'); // Définir la variable ici pour qu'elle soit accessible partout

    if(confirm_password.value == "") {
        if(confirm_password_error) confirm_password_error.classList.remove('titanic');
        return 1;
    } 
    else if(confirm_password.value != document.querySelector('#password').value) {
        if(confirm_password_error) confirm_password_error.classList.remove('titanic');
        return 1;
    }
    else {
        if(confirm_password_error) confirm_password_error.classList.add('titanic');
        return 0;
    } 
} 


const f = document.querySelector('#submitform');

if (f) {
    f.addEventListener("submit", function(event) {
        let nb_errors = 0;
        nb_errors += check_email();
        nb_errors += check_name();
        nb_errors += check_password();
        nb_errors += check_comfirm_password();

        console.log("nb_errors : ", nb_errors);

        if (nb_errors > 0) {
            // on bloque l'envoi seulement s'il y a des erreurs
            event.preventDefault();
        }
        // sinon on laisse le formulaire se soumettre normalement vers inscription.php
    });
}



