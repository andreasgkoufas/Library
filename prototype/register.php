<?php
/**
 * Σελίδα εγγραφής χρήστη.
 *
 * GET  : εμφανίζει τη φόρμα.
 * POST : ελέγχει τα δεδομένα στον server και, αν είναι σωστά,
 *        δημιουργεί τον χρήστη με τον ρόλο που αντιστοιχεί στον ειδικό κωδικό.
 */
require_once __DIR__ . '/includes/bootstrap.php';

// Αν ο χρήστης είναι ήδη συνδεδεμένος, δεν χρειάζεται εγγραφή
if (Auth::isLoggedIn()) {
    redirect('dashboard.php');
}

$errors = [];
$old = ['username' => '', 'email' => '', 'role' => ''];   // τιμές για επαναφόρτωση της φόρμας

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Συλλογή δεδομένων (τα passwords δεν γίνονται trim)
    $data = [
        'username'          => trim($_POST['username'] ?? ''),
        'email'             => trim($_POST['email'] ?? ''),
        'password'          => $_POST['password'] ?? '',
        'password_confirm'  => $_POST['password_confirm'] ?? '',
        'role'              => $_POST['role'] ?? '',
        'registration_code' => trim($_POST['registration_code'] ?? ''),
    ];
    $old = ['username' => $data['username'], 'email' => $data['email'], 'role' => $data['role']];

    // 1. Έλεγχος εγκυρότητας πεδίων
    $errors = Validator::validateRegistration($data);

    // 2. Έλεγχος μοναδικότητας στη βάση
    if (empty($errors)) {
        $userModel = new User(Database::getConnection());

        if ($userModel->usernameExists($data['username'])) {
            $errors['username'] = 'Το όνομα χρήστη χρησιμοποιείται ήδη.';
        }
        if ($userModel->emailExists($data['email'])) {
            $errors['email'] = 'Υπάρχει ήδη λογαριασμός με αυτό το email.';
        }

        // 3. Δημιουργία χρήστη με τον αντίστοιχο ρόλο
        if (empty($errors)) {
            $userModel->create($data['username'], $data['email'], $data['password'], ROLE_OPTIONS[$data['role']]);
            redirect('login.php?registered=1');
        }
    }
}

$pageTitle = 'Εγγραφή';
$extraJs = ['assets/js/validation.js'];
require __DIR__ . '/includes/header.php';

/**
 * Εμφανίζει το μήνυμα σφάλματος ενός πεδίου (αν υπάρχει).
 * Το ίδιο στοιχείο χρησιμοποιείται και από τη JavaScript.
 */
$fieldError = fn(string $field): string =>
    '<p class="field-error" id="' . $field . '-error" aria-live="polite">' . e($errors[$field] ?? '') . '</p>';
?>

<section class="section auth-section">
    <div class="container">
        <div class="auth-card">
            <h1>Εγγραφή</h1>
            <p class="muted">Δημιουργήστε λογαριασμό με τον ειδικό κωδικό που σας έδωσε η Διεύθυνση της βιβλιοθήκης.</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error" role="alert">Η εγγραφή δεν ολοκληρώθηκε. Διορθώστε τα πεδία που σημειώνονται.</div>
            <?php endif; ?>

            <form id="register-form" method="post" action="register.php" novalidate>
                <div class="form-group">
                    <label for="username">Όνομα χρήστη</label>
                    <input type="text" id="username" name="username" value="<?= e($old['username']) ?>"
                           autocomplete="username" placeholder="maria_p" class="<?= isset($errors['username']) ? 'invalid' : '' ?>">
                    <?= $fieldError('username') ?>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($old['email']) ?>"
                           autocomplete="email" placeholder="maria@example.com" class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
                    <?= $fieldError('email') ?>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Κωδικός</label>
                        <input type="password" id="password" name="password" autocomplete="new-password"
                               class="<?= isset($errors['password']) ? 'invalid' : '' ?>">
                        <p class="hint">Τουλάχιστον 8 χαρακτήρες, με γράμμα και αριθμό.</p>
                        <?= $fieldError('password') ?>
                    </div>
                    <div class="form-group">
                        <label for="password_confirm">Επιβεβαίωση κωδικού</label>
                        <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password"
                               class="<?= isset($errors['password_confirm']) ? 'invalid' : '' ?>">
                        <?= $fieldError('password_confirm') ?>
                    </div>
                </div>

                <fieldset class="form-group role-choice">
                    <legend>Ρόλος</legend>
                    <label class="radio-card">
                        <input type="radio" name="role" value="member" <?= $old['role'] === 'member' ? 'checked' : '' ?>>
                        <span>Μέλος</span>
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="role" value="librarian" <?= $old['role'] === 'librarian' ? 'checked' : '' ?>>
                        <span>Βιβλιοθηκονόμος</span>
                    </label>
                    <?= $fieldError('role') ?>
                </fieldset>

                <div class="form-group">
                    <label for="registration_code">Ειδικός κωδικός εγγραφής</label>
                    <input type="text" id="registration_code" name="registration_code" autocomplete="off"
                           class="<?= isset($errors['registration_code']) ? 'invalid' : '' ?>">
                    <?= $fieldError('registration_code') ?>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Εγγραφή</button>
            </form>

            <p class="auth-switch">Έχετε ήδη λογαριασμό; <a href="login.php">Συνδεθείτε</a></p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
