<?php
/**
 * Σελίδες του dashboard και οι ρόλοι που έχουν πρόσβαση (RBAC).
 * Από εδώ φτιάχνεται και το μενού κάθε ρόλου.
 */
if (!defined('APP_RUNNING')) { http_response_code(403); exit('Forbidden Action'); }

const DASHBOARD_PAGES = [
    'home' => [
        'title' => 'Αρχική',
        'icon'  => '⌂',
        'roles' => [ROLE_MEMBER, ROLE_LIBRARIAN],
        'view'  => 'views/home.php',
    ],

    // Μέλος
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

    // Βιβλιοθηκονόμος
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
