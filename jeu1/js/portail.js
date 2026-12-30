document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('login-form');
    const passwordInput = document.getElementById('password');
    const errorMessage = document.getElementById('error-message');

    // Le mot de passe correct, trouvé dans le commentaire HTML
    const correctPassword = 'protocol1337';

    let failedAttempts = 0;

    const hintMessage1 = document.getElementById('hint-message1');
    const hintMessage2 = document.getElementById('hint-message2');
    const hintMessage3 = document.getElementById('hint-message3');

    if (!loginForm || !passwordInput || !errorMessage) {
        return;
    }

    loginForm.addEventListener('submit', (event) => {
        event.preventDefault();

        const enteredPassword = passwordInput.value;

        if (enteredPassword === correctPassword) {
            errorMessage.textContent = 'Accès autorisé... Redirection.';
            errorMessage.style.color = 'var(--primary-color)';

            failedAttempts = 0;
            if (hintMessage1) hintMessage1.style.display = 'none';
            if (hintMessage2) hintMessage2.style.display = 'none';
            if (hintMessage3) hintMessage3.style.display = 'none';

            setTimeout(() => {
                window.location.href = 'salle-serveur.html';
            }, 2000);
        } else {
            errorMessage.textContent = 'ERREUR : Mot de passe incorrect.';
            passwordInput.value = '';
            passwordInput.focus();
            failedAttempts++;

            if (failedAttempts === 3 && hintMessage1) {
                hintMessage1.style.display = 'block';
            }
            if (failedAttempts === 5 && hintMessage2) {
                hintMessage2.style.display = 'block';
            }
            if (failedAttempts === 7 && hintMessage3) {
                hintMessage3.style.display = 'block';
            }
        }
    });
});