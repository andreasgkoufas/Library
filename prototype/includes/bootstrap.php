<?php
/**
 * Φορτώνεται πρώτο από κάθε σελίδα: ρυθμίσεις, κλάσεις, session.
 */

// Τα αρχεία των includes/ και views/ ελέγχουν αυτή τη σταθερά,
// ώστε να μην ανοίγουν απευθείας από τον browser.
define('APP_RUNNING', true);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Validator.php';
require_once __DIR__ . '/../classes/Auth.php';

Auth::startSession();

/**
 * Escape κειμένου για HTML (προστασία από XSS).
 *
 * @param string|null $value
 * @return string
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * @param string $url
 * @return void
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
