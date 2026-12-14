<?php
/**
 * Ρυθμίσεις εφαρμογής.
 */

// Σύνδεση με τη βάση δεδομένων (προεπιλογές XAMPP)
define('DB_HOST', 'localhost');
define('DB_NAME', 'library_db');
define('DB_USER', 'root');
define('DB_PASS', '');            // Σε MAMP ο προεπιλεγμένος κωδικός είναι 'root'
define('DB_DSN', 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4');

define('APP_NAME', 'Δημοτική Βιβλιοθήκη Ραφήνας - Πικερμίου');

// Θέση της βιβλιοθήκης στον χάρτη (Κοινότητα Πικερμίου)
define('LIBRARY_LAT', 38.0000);
define('LIBRARY_LNG', 23.9333);

// Ρόλοι (ίδια role_id με τον πίνακα roles)
define('ROLE_MEMBER', 1);
define('ROLE_LIBRARIAN', 2);

const ROLE_OPTIONS = [
    'member'    => ROLE_MEMBER,
    'librarian' => ROLE_LIBRARIAN,
];

const ROLE_LABELS = [
    ROLE_MEMBER    => 'Μέλος',
    ROLE_LIBRARIAN => 'Βιβλιοθηκονόμος',
];

// Κωδικοί εγγραφής ανά ρόλο. Ελέγχονται μόνο στον server.
const REGISTRATION_CODES = [
    ROLE_MEMBER    => 'MEMB2026',
    ROLE_LIBRARIAN => 'LIBR2026',
];
