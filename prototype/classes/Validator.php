<?php
/**
 * Class Validator
 *
 * Έλεγχος εγκυρότητας των δεδομένων των φορμών στην πλευρά του server.
 * Οι κανόνες είναι ίδιοι με αυτούς του assets/js/validation.js, αλλά ο
 * έλεγχος εδώ είναι ο τελικός, γιατί ο έλεγχος του browser μπορεί να
 * παρακαμφθεί (π.χ. αν απενεργοποιηθεί η JavaScript).
 */
class Validator
{
    /** Κανονική έκφραση για username: 3-20 λατινικοί χαρακτήρες, αριθμοί ή _ */
    public const USERNAME_PATTERN = '/^[A-Za-z0-9_]{3,20}$/';

    /** Ελάχιστο μήκος κωδικού */
    public const PASSWORD_MIN_LENGTH = 8;

    /**
     * Ελέγχει τα δεδομένα της φόρμας εγγραφής.
     *
     * @param array $data Τα δεδομένα της φόρμας (ήδη trimmed)
     * @return array Πίνακας σφαλμάτων ανά πεδίο (κενός αν όλα είναι σωστά)
     */
    public static function validateRegistration(array $data): array
    {
        $errors = [];

        // Username
        if ($data['username'] === '') {
            $errors['username'] = 'Συμπληρώστε όνομα χρήστη.';
        } elseif (!preg_match(self::USERNAME_PATTERN, $data['username'])) {
            $errors['username'] = 'Το όνομα χρήστη πρέπει να έχει 3-20 λατινικούς χαρακτήρες, αριθμούς ή _.';
        }

        // Email
        if ($data['email'] === '') {
            $errors['email'] = 'Συμπληρώστε email.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 120) {
            $errors['email'] = 'Το email δεν είναι έγκυρο.';
        }

        // Password
        $passwordError = self::checkPassword($data['password']);
        if ($passwordError !== null) {
            $errors['password'] = $passwordError;
        }

        // Επιβεβαίωση password
        if ($data['password_confirm'] !== $data['password']) {
            $errors['password_confirm'] = 'Οι κωδικοί δεν ταιριάζουν.';
        }

        // Ρόλος
        if (!array_key_exists($data['role'], ROLE_OPTIONS)) {
            $errors['role'] = 'Επιλέξτε ρόλο.';
        }

        // Ειδικός κωδικός εγγραφής: πρέπει να αντιστοιχεί στον ρόλο που επιλέχθηκε
        if ($data['registration_code'] === '') {
            $errors['registration_code'] = 'Συμπληρώστε τον ειδικό κωδικό εγγραφής.';
        } elseif (!isset($errors['role'])) {
            $roleId = ROLE_OPTIONS[$data['role']];
            if (!hash_equals(REGISTRATION_CODES[$roleId], $data['registration_code'])) {
                $errors['registration_code'] = 'Ο ειδικός κωδικός εγγραφής δεν είναι σωστός για τον ρόλο που επιλέξατε.';
            }
        }

        return $errors;
    }

    /**
     * Ελέγχει τα δεδομένα της φόρμας σύνδεσης.
     *
     * @param array $data Τα δεδομένα της φόρμας
     * @return array Πίνακας σφαλμάτων ανά πεδίο
     */
    public static function validateLogin(array $data): array
    {
        $errors = [];

        if ($data['email'] === '') {
            $errors['email'] = 'Συμπληρώστε email.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Το email δεν είναι έγκυρο.';
        }

        if ($data['password'] === '') {
            $errors['password'] = 'Συμπληρώστε κωδικό.';
        }

        return $errors;
    }

    /**
     * Ελέγχει την πολυπλοκότητα του κωδικού.
     *
     * @param string $password
     * @return string|null Μήνυμα σφάλματος ή null αν ο κωδικός είναι αποδεκτός
     */
    private static function checkPassword(string $password): ?string
    {
        if ($password === '') {
            return 'Συμπληρώστε κωδικό.';
        }
        if (mb_strlen($password) < self::PASSWORD_MIN_LENGTH) {
            return 'Ο κωδικός πρέπει να έχει τουλάχιστον ' . self::PASSWORD_MIN_LENGTH . ' χαρακτήρες.';
        }
        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            return 'Ο κωδικός πρέπει να περιέχει τουλάχιστον ένα γράμμα και έναν αριθμό.';
        }
        return null;
    }
}
