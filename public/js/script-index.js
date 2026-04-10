console.log("je suis dans script.js");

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


// sélection du form #submitform
const f = document.querySelector('#submitform');

if (f) {
    // je crée un écouteur d'événement pour gérer la soumission du form
    f.addEventListener("submit", function(event) {
        event.preventDefault();

        let nb_errors = 0;
        nb_errors += check_email();
        nb_errors += check_password();

        if (nb_errors === 0) {
            // on laisse PHP gérer la redirection (admin/client)
            f.submit();
        }
    });
}

