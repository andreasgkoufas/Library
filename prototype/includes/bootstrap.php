<?php
/**
 * Αρχικοποίηση εφαρμογής.
 *
 * Φορτώνεται πρώτο από κάθε σελίδα: ρυθμίσεις, κλάσεις, session
 * και βοηθητικές συναρτήσεις.
 */

// Σταθερά που δείχνει ότι ένα αρχείο φορτώθηκε μέσα από την εφαρμογή.
// Τα αρχεία των φακέλων includes/ και views/ την ελέγχουν, ώστε να μην
// ανοίγουν αν κάποιος τα ζητήσει απευθείας από τον browser.
define('APP_RUNNING', true);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Validator.php';
require_once __DIR__ . '/../classes/Auth.php';

Auth::startSession();

/**
 * Ασφαλής εμφάνιση κειμένου σε HTML (προστασία από XSS).
 *
 * @param string|null $value
 * @return string
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Ανακατεύθυνση σε άλλη σελίδα και τερματισμός της εκτέλεσης.
 *
 * @param string $url
 * @return void
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
