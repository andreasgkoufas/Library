<?php
/**
 * Κοινή κεφαλίδα των δημόσιων σελίδων (αρχική, σύνδεση, εγγραφή).
 *
 * Μεταβλητές που μπορεί να ορίσει η σελίδα πριν το include:
 *   $pageTitle  string  Τίτλος της σελίδας
 *   $extraHead  string  Επιπλέον στοιχεία για το <head> (π.χ. CSS του Leaflet)
 *   $extraJs    array   Επιπλέον αρχεία JavaScript
 */
if (!defined('APP_RUNNING')) { http_response_code(403); exit('Forbidden Action'); }

$pageTitle = $pageTitle ?? APP_NAME;
$extraJs   = $extraJs ?? [];
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <?= $extraHead ?? '' ?>
    <script src="assets/js/main.js" defer></script>
    <?php foreach ($extraJs as $script): ?>
        <script src="<?= e($script) ?>" defer></script>
    <?php endforeach; ?>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="brand">
            <img src="pictures/logo.png" alt="" class="brand-logo" width="40" height="40">
            <span class="brand-text">Δημοτική Βιβλιοθήκη<br><strong>Ραφήνας - Πικερμίου</strong></span>
        </a>

        <button class="nav-toggle" type="button" aria-label="Άνοιγμα μενού" aria-expanded="false" aria-controls="main-nav">
            <span class="nav-toggle-bar"></span>
            <span class="nav-toggle-bar"></span>
            <span class="nav-toggle-bar"></span>
        </button>

        <nav id="main-nav" class="main-nav">
            <a href="index.php#about">Η βιβλιοθήκη</a>
            <a href="index.php#services">Υπηρεσίες</a>
            <a href="index.php#location">Πού θα μας βρείτε</a>
            <?php if (Auth::isLoggedIn()): ?>
                <a href="dashboard.php" class="btn btn-soft">Dashboard</a>
                <a href="logout.php" class="btn btn-primary">Αποσύνδεση</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-soft">Σύνδεση</a>
                <a href="register.php" class="btn btn-primary">Εγγραφή</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
