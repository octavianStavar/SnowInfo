/**
 * Validare - Formulare Client-side
 */

document.addEventListener('DOMContentLoaded', function() {
    // Validare Formular Înregistrare
    const registrationForm = document.getElementById('registrationForm');
    if (registrationForm) {
        registrationForm.addEventListener('submit', function(e) {
            if (!validateRegistrationForm()) {
                e.preventDefault();
            }
        });
    }

    // Validare Formular Login
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            if (!validateLoginForm()) {
                e.preventDefault();
            }
        });
    }
});

/**
 * Validare Formular Înregistrare
 */
function validateRegistrationForm() {
    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const fullName = document.getElementById('fullName').value.trim();

    // Validare username (3-20 caractere)
    const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
    if (!usernameRegex.test(username)) {
        showError('Username trebuie să conțină 3-20 caractere (litere, numere, underscore)');
        return false;
    }

    // Validare email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        showError('Email-ul nu este valid');
        return false;
    }

    // Validare parolă (minim 6 caractere)
    if (password.length < 6) {
        showError('Parola trebuie să aibă minim 6 caractere');
        return false;
    }

    // Validare confirmare parolă
    if (password !== confirmPassword) {
        showError('Parolele nu se potrivesc');
        return false;
    }

    // Validare nume complet
    if (fullName.length < 3) {
        showError('Numele complet trebuie să aibă minim 3 caractere');
        return false;
    }

    return true;
}

/**
 * Validare Formular Login
 */
function validateLoginForm() {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;

    if (username.length === 0) {
        showError('Username este obligatoriu');
        return false;
    }

    if (password.length === 0) {
        showError('Parola este obligatorie');
        return false;
    }

    return true;
}

/**
 * Afișare mesaj de eroare
 */
function showError(message) {
    // Crează alert element
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-danger alert-dismissible fade show';
    alertDiv.role = 'alert';
    alertDiv.innerHTML = `
        <i class="fas fa-exclamation-circle"></i> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    // Inserează alert-ul în form
    const form = document.querySelector('form');
    if (form) {
        form.insertBefore(alertDiv, form.firstChild);
    }

    // Auto-remove după 5 secunde
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

/**
 * Validare Real-time pentru input
 */
function setupRealTimeValidation() {
    const usernameInput = document.getElementById('username');
    if (usernameInput) {
        usernameInput.addEventListener('blur', function() {
            const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
            if (!usernameRegex.test(this.value) && this.value.length > 0) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    }

    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(this.value) && this.value.length > 0) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', setupRealTimeValidation);
