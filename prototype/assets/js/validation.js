/**
 * Έλεγχος εγκυρότητας των φορμών Εγγραφής και Σύνδεσης στον browser.
 * Ίδιοι κανόνες με την κλάση Validator. Ο τελικός έλεγχος γίνεται στον server.
 */

const USERNAME_PATTERN = /^[A-Za-z0-9_]{3,20}$/;
const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const PASSWORD_MIN_LENGTH = 8;

/**
 * Έλεγχος μιας φόρμας. Κάθε κανόνας επιστρέφει μήνυμα σφάλματος ή ''.
 */
class FormValidator {
    /**
     * @param {HTMLFormElement} form  Η φόρμα
     * @param {Object} rules          { όνομαΠεδίου: (form) => μήνυμα }
     */
    constructor(form, rules) {
        this.form = form;
        this.rules = rules;

        this.form.addEventListener('submit', (event) => this.handleSubmit(event));

        // Έλεγχος στο blur, καθάρισμα του μηνύματος όταν ο χρήστης ξαναγράφει
        for (const fieldName of Object.keys(this.rules)) {
            for (const input of this.form.querySelectorAll(`[name="${fieldName}"]`)) {
                input.addEventListener('blur', () => this.validateField(fieldName));
                input.addEventListener('input', () => this.clearError(fieldName));
                input.addEventListener('change', () => this.validateField(fieldName));
            }
        }
    }

    /**
     * Ελέγχει ένα πεδίο και εμφανίζει το μήνυμα σφάλματος.
     * @param {string} fieldName
     * @returns {boolean} true αν το πεδίο είναι σωστό
     */
    validateField(fieldName) {
        const message = this.rules[fieldName](this.form);
        this.showError(fieldName, message);
        return message === '';
    }

    /**
     * Εμφανίζει (ή καθαρίζει) το μήνυμα σφάλματος ενός πεδίου.
     * @param {string} fieldName
     * @param {string} message
     */
    showError(fieldName, message) {
        const errorElement = this.form.querySelector(`#${fieldName}-error`);
        if (errorElement !== null) {
            errorElement.textContent = message;
        }
        for (const input of this.form.querySelectorAll(`[name="${fieldName}"]`)) {
            input.classList.toggle('invalid', message !== '');
            input.setAttribute('aria-invalid', String(message !== ''));
        }
    }

    /**
     * @param {string} fieldName
     */
    clearError(fieldName) {
        this.showError(fieldName, '');
    }

    /**
     * Ελέγχει όλα τα πεδία. Αν υπάρχει λάθος, ακυρώνει την αποστολή
     * και μεταφέρει τον κέρσορα στο πρώτο λάθος πεδίο.
     * @param {SubmitEvent} event
     */
    handleSubmit(event) {
        const invalidFields = Object.keys(this.rules).filter((name) => !this.validateField(name));

        if (invalidFields.length > 0) {
            event.preventDefault();
            this.form.querySelector(`[name="${invalidFields[0]}"]`).focus();
        }
    }
}

/**
 * @param {HTMLFormElement} form
 * @param {string} name
 * @returns {string} η τιμή του πεδίου χωρίς κενά
 */
const valueOf = (form, name) => form.querySelector(`[name="${name}"]`).value.trim();

const registerRules = {
    username: (form) => {
        const value = valueOf(form, 'username');
        if (value === '') return 'Συμπληρώστε όνομα χρήστη.';
        if (!USERNAME_PATTERN.test(value)) return 'Το όνομα χρήστη πρέπει να έχει 3-20 λατινικούς χαρακτήρες, αριθμούς ή _.';
        return '';
    },
    email: (form) => {
        const value = valueOf(form, 'email');
        if (value === '') return 'Συμπληρώστε email.';
        if (!EMAIL_PATTERN.test(value)) return 'Το email δεν είναι έγκυρο.';
        return '';
    },
    password: (form) => {
        const value = form.querySelector('[name="password"]').value;
        if (value === '') return 'Συμπληρώστε κωδικό.';
        if (value.length < PASSWORD_MIN_LENGTH) return `Ο κωδικός πρέπει να έχει τουλάχιστον ${PASSWORD_MIN_LENGTH} χαρακτήρες.`;
        if (!/[A-Za-z]/.test(value) || !/[0-9]/.test(value)) return 'Ο κωδικός πρέπει να περιέχει τουλάχιστον ένα γράμμα και έναν αριθμό.';
        return '';
    },
    password_confirm: (form) => {
        const password = form.querySelector('[name="password"]').value;
        const confirm = form.querySelector('[name="password_confirm"]').value;
        if (confirm === '') return 'Επαναλάβετε τον κωδικό.';
        if (confirm !== password) return 'Οι κωδικοί δεν ταιριάζουν.';
        return '';
    },
    role: (form) => {
        const checked = form.querySelector('[name="role"]:checked');
        return checked === null ? 'Επιλέξτε ρόλο.' : '';
    },
    // Η αντιστοίχιση κωδικού-ρόλου γίνεται μόνο στον server, για να μη φαίνονται οι κωδικοί
    registration_code: (form) => (valueOf(form, 'registration_code') === '' ? 'Συμπληρώστε τον ειδικό κωδικό εγγραφής.' : '')
};

const loginRules = {
    email: registerRules.email,
    password: (form) => (form.querySelector('[name="password"]').value === '' ? 'Συμπληρώστε κωδικό.' : '')
};

function initValidation() {
    const registerForm = document.querySelector('#register-form');
    const loginForm = document.querySelector('#login-form');

    if (registerForm !== null) {
        new FormValidator(registerForm, registerRules);
    }
    if (loginForm !== null) {
        new FormValidator(loginForm, loginRules);
    }
}

document.addEventListener('DOMContentLoaded', initValidation);
