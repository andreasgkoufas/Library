/**
 * validation.js
 * Έλεγχος εγκυρότητας των φορμών Εγγραφής και Σύνδεσης στον browser.
 *
 * Οι κανόνες είναι ίδιοι με αυτούς της κλάσης Validator (PHP).
 * Ο έλεγχος εδώ βοηθά τον χρήστη να διορθώσει τα λάθη πριν σταλεί η φόρμα.
 * Ο τελικός έλεγχος γίνεται πάντα στον server.
 */

/** Κανόνες εγκυρότητας (ίδιοι με τον server) */
const USERNAME_PATTERN = /^[A-Za-z0-9_]{3,20}$/;
const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const PASSWORD_MIN_LENGTH = 8;

/**
 * Κλάση που διαχειρίζεται τον έλεγχο μιας φόρμας.
 * Για κάθε πεδίο ορίζεται μια συνάρτηση ελέγχου που επιστρέφει
 * μήνυμα σφάλματος ή κενή συμβολοσειρά αν η τιμή είναι σωστή.
 */
class FormValidator {
    /**
     * @param {HTMLFormElement} form  Η φόρμα
     * @param {Object} rules          { όνομαΠεδίου: (form) => μήνυμα }
     */
    constructor(form, rules) {
        this.form = form;
        this.rules = rules;

        // Έλεγχος κατά την υποβολή
        this.form.addEventListener('submit', (event) => this.handleSubmit(event));

        // Έλεγχος κάθε πεδίου όταν ο χρήστης φεύγει από αυτό (blur)
        // και καθάρισμα του μηνύματος όταν ξαναγράφει (input)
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
     * Καθαρίζει το μήνυμα σφάλματος ενός πεδίου.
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
 * Επιστρέφει την τιμή ενός πεδίου χωρίς κενά στην αρχή/τέλος.
 * @param {HTMLFormElement} form
 * @param {string} name
 * @returns {string}
 */
const valueOf = (form, name) => form.querySelector(`[name="${name}"]`).value.trim();

/** Κανόνες της φόρμας Εγγραφής */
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
    // Ο browser ελέγχει μόνο ότι συμπληρώθηκε. Η αντιστοίχιση με τον ρόλο
    // γίνεται μόνο στον server, ώστε οι κωδικοί να μη φαίνονται στη JavaScript.
    registration_code: (form) => (valueOf(form, 'registration_code') === '' ? 'Συμπληρώστε τον ειδικό κωδικό εγγραφής.' : '')
};

/** Κανόνες της φόρμας Σύνδεσης */
const loginRules = {
    email: registerRules.email,
    password: (form) => (form.querySelector('[name="password"]').value === '' ? 'Συμπληρώστε κωδικό.' : '')
};

/**
 * Ενεργοποιεί τον έλεγχο στη φόρμα που υπάρχει στη σελίδα.
 */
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
