<?php
/**
 * Σύνδεση PDO με τη βάση (Singleton: μία σύνδεση ανά αίτημα).
 */
class Database
{
    /** @var PDO|null */
    private static ?PDO $connection = null;

    /**
     * @return PDO
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            try {
                self::$connection = new PDO(DB_DSN, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // Δεν εμφανίζουμε τεχνικές λεπτομέρειες στον χρήστη
                error_log('DB connection error: ' . $e->getMessage());
                http_response_code(500);
                exit('Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.');
            }
        }
        return self::$connection;
    }
}
