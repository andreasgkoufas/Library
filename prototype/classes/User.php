<?php
/**
 * Class User
 *
 * Μοντέλο για τον πίνακα users. Περιέχει όλα τα ερωτήματα (queries)
 * που αφορούν χρήστες. Όλα τα ερωτήματα είναι prepared statements
 * για προστασία από SQL injection.
 */
class User
{
    /** @var PDO */
    private PDO $db;

    /**
     * @param PDO $db Σύνδεση με τη βάση δεδομένων
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Αναζητά χρήστη με βάση το email.
     *
     * @param string $email
     * @return array|null Τα στοιχεία του χρήστη ή null αν δεν βρεθεί
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT user_id, username, email, password_hash, role_id
               FROM users
              WHERE email = :email
              LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Ελέγχει αν υπάρχει ήδη το username.
     *
     * @param string $username
     * @return bool
     */
    public function usernameExists(string $username): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE username = :username');
        $stmt->execute([':username' => $username]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Ελέγχει αν υπάρχει ήδη το email.
     *
     * @param string $email
     * @return bool
     */
    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Δημιουργεί νέο χρήστη. Ο κωδικός αποθηκεύεται ΜΟΝΟ ως hash.
     *
     * @param string $username
     * @param string $email
     * @param string $password Ο κωδικός σε απλό κείμενο (δεν αποθηκεύεται)
     * @param int    $roleId   ROLE_MEMBER ή ROLE_LIBRARIAN
     * @return int Το user_id του νέου χρήστη
     */
    public function create(string $username, string $email, string $password, int $roleId): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password_hash, role_id)
             VALUES (:username, :email, :password_hash, :role_id)'
        );
        $stmt->execute([
            ':username'      => $username,
            ':email'         => $email,
            ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ':role_id'       => $roleId,
        ]);
        return (int) $this->db->lastInsertId();
    }
}
