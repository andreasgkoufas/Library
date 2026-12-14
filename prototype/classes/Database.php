<?php
/**
 * Class Database
 *
 * Διαχειρίζεται τη σύνδεση με τη βάση δεδομένων μέσω PDO.
 * Χρησιμοποιεί το πρότυπο Singleton, ώστε σε κάθε αίτημα (request)
 * να ανοίγει μόνο μία σύνδεση, την οποία μοιράζονται όλες οι κλάσεις.
 */
class Database
{
    /** @var PDO|null Η μοναδική σύνδεση της εφαρμογής */
    private static ?PDO $connection = null;

    /**
     * Επιστρέφει τη σύνδεση PDO (τη δημιουργεί την πρώτη φορά).
     *
     * @return PDO
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            try {
                self::$connection = new PDO(DB_DSN, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // σφάλματα ως εξαιρέσεις
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // αποτελέσματα ως associative arrays
                    PDO::ATTR_EMULATE_PREPARES   => false,                  // πραγματικά prepared statements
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
