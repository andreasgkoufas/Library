<?php
/**
 * Sessions, σύνδεση/αποσύνδεση και έλεγχος ρόλων (RBAC).
 */
class Auth
{
    /**
     * @return void
     */
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'httponly' => true,       // όχι πρόσβαση από JavaScript
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    /**
     * Αποθηκεύει στο session user_id, username, role_id.
     *
     * @param array $user Γραμμή του πίνακα users
     * @return void
     */
    public static function login(array $user): void
    {
        // Προστασία από session fixation
        session_regenerate_id(true);

        $_SESSION['user_id']  = (int) $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id']  = (int) $user['role_id'];
    }

    /**
     * @return void
     */
    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        session_destroy();
    }

    /**
     * @return bool true αν υπάρχει συνδεδεμένος χρήστης
     */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * @return int|null Το role_id του συνδεδεμένου χρήστη
     */
    public static function roleId(): ?int
    {
        return $_SESSION['role_id'] ?? null;
    }

    /**
     * @return string|null Το username του συνδεδεμένου χρήστη
     */
    public static function username(): ?string
    {
        return $_SESSION['username'] ?? null;
    }

    /**
     * @param int[] $roleIds Επιτρεπόμενοι ρόλοι
     * @return bool
     */
    public static function hasRole(array $roleIds): bool
    {
        return self::isLoggedIn() && in_array(self::roleId(), $roleIds, true);
    }

    /**
     * Χωρίς ενεργό session ανακατευθύνει στη σελίδα σύνδεσης.
     *
     * @return void
     */
    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            redirect('login.php?required=1');
        }
    }
}
