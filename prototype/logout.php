<?php
/**
 * Αποσύνδεση: καταστρέφει το session και επιστρέφει στη δημόσια σελίδα.
 */
require_once __DIR__ . '/includes/bootstrap.php';

Auth::logout();
redirect('index.php');
