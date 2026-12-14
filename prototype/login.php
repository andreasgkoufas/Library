<?php
/**
 * Σελίδα σύνδεσης χρήστη.
 *
 * Ελέγχει email και password, και σε επιτυχία δημιουργεί session
 * με user_id, username, role_id και μεταφέρει τον χρήστη στο dashboard.
 */
require_once __DIR__ . '/includes/bootstrap.php';

if (Auth::isLoggedIn()) {
    redirect('dashboard.php');
}

$errors = [];
$loginError = '';
$oldEmail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'email'    => trim($_POST['email'] ?? ''),
        'password' => $_POST['password'] ?? '',
    ];
    $oldEmail = $data['email'];

    $errors = Validator::validateLogin($data);

    if (empty($errors)) {
        $userModel = new User(Database::getConnection());
        $user = $userModel->findByEmail($data['email']);

        // Ίδιο μήνυμα είτε λείπει το email είτε είναι λάθος ο κωδικός,
        // ώστε να μη φαίνεται ποια email είναι εγγεγραμμένα.
        if ($user !== null && password_verify($data['password'], $user['password_hash'])) {
            Auth::login($user);
            redirect('dashboard.php');
        }
        $loginError = 'Λάθος email ή κωδικός.';
    }
}

$pageTitle = 'Σύνδεση';
$extraJs = ['assets/js/validation.js'];
require __DIR__ . '/includes/header.php';
?>

<section class="section auth-section">
    <div class="container">
        <div class="auth-card auth-card-narrow">
            <h1>Σύνδεση</h1>

            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success" role="status">Η εγγραφή ολοκληρώθηκε. Συνδεθείτε με το email και τον κωδικό σας.</div>
            <?php elseif (isset($_GET['required'])): ?>
                <div class="alert alert-info" role="status">Συνδεθείτε για να δείτε αυτή τη σελίδα.</div>
            <?php endif; ?>

            <?php if ($loginError !== ''): ?>
                <div class="alert alert-error" role="alert"><?= e($loginError) ?></div>
            <?php endif; ?>

            <form id="login-form" method="post" action="login.php" novalidate>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($oldEmail) ?>" autocomplete="email"
                           placeholder="maria@example.com" class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
                    <p class="field-error" id="email-error" aria-live="polite"><?= e($errors['email'] ?? '') ?></p>
                </div>

                <div class="form-group">
                    <label for="password">Κωδικός</label>
                    <input type="password" id="password" name="password" autocomplete="current-password"
                           class="<?= isset($errors['password']) ? 'invalid' : '' ?>">
                    <p class="field-error" id="password-error" aria-live="polite"><?= e($errors['password'] ?? '') ?></p>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Σύνδεση</button>
            </form>

            <p class="auth-switch">Δεν έχετε λογαριασμό; <a href="register.php">Κάντε εγγραφή</a></p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
