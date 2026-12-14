<?php
/**
 * Ορισμός των σελίδων του dashboard και των ρόλων που έχουν πρόσβαση (RBAC).
 *
 * Κάθε σελίδα έχει:
 *   title : τίτλος στο μενού
 *   icon  : σύμβολο του μενού
 *   roles : ρόλοι που επιτρέπεται να τη δουν
 *   view  : αρχείο με το περιεχόμενο της σελίδας
 *
 * Το μενού κάθε χρήστη φτιάχνεται αυτόματα από τις σελίδες
 * που επιτρέπονται στον ρόλο του.
 */
if (!defined('APP_RUNNING')) { http_response_code(403); exit('Forbidden Action'); }

const DASHBOARD_PAGES = [
    'home' => [
        'title' => 'Αρχική',
        'icon'  => '⌂',
        'roles' => [ROLE_MEMBER, ROLE_LIBRARIAN],
        'view'  => 'views/home.php',
    ],

    // ---------- Σελίδες Μέλους ----------
    'catalog' => [
        'title' => 'Κατάλογος βιβλίων',
        'icon'  => '📚',
        'roles' => [ROLE_MEMBER],
        'view'  => 'views/member/catalog.php',
    ],
    'my-reservations' => [
        'title' => 'Οι κρατήσεις μου',
        'icon'  => '🔖',
        'roles' => [ROLE_MEMBER],
        'view'  => 'views/member/reservations.php',
    ],
    'my-loans' => [
        'title' => 'Οι δανεισμοί μου',
        'icon'  => '📖',
        'roles' => [ROLE_MEMBER],
        'view'  => 'views/member/loans.php',
    ],

    // ---------- Σελίδες Βιβλιοθηκονόμου ----------
    'manage-books' => [
        'title' => 'Διαχείριση βιβλίων',
        'icon'  => '📚',
        'roles' => [ROLE_LIBRARIAN],
        'view'  => 'views/librarian/books.php',
    ],
    'manage-reservations' => [
        'title' => 'Διαχείριση κρατήσεων',
        'icon'  => '🔖',
        'roles' => [ROLE_LIBRARIAN],
        'view'  => 'views/librarian/reservations.php',
    ],
    'manage-loans' => [
        'title' => 'Διαχείριση δανεισμών',
        'icon'  => '📖',
        'roles' => [ROLE_LIBRARIAN],
        'view'  => 'views/librarian/loans.php',
    ],
];

/**
 * Επιστρέφει τις σελίδες του μενού για έναν ρόλο.
 *
 * @param int $roleId
 * @return array Οι σελίδες στις οποίες έχει πρόσβαση ο ρόλος
 */
function menuForRole(int $roleId): array
{
    return array_filter(
        DASHBOARD_PAGES,
        fn(array $page): bool => in_array($roleId, $page['roles'], true)
    );
}
