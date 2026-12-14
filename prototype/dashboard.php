<?php
/**
 * Κοινό dashboard της εφαρμογής.
 *
 * - Προσβάσιμο μόνο σε συνδεδεμένους χρήστες (αλλιώς ανακατεύθυνση στη σύνδεση).
 * - Το μενού εξαρτάται από τον ρόλο του χρήστη (Μέλος / Βιβλιοθηκονόμος).
 * - Η σελίδα επιλέγεται με την παράμετρο ?page=..., π.χ. dashboard.php?page=catalog
 * - Αν ο χρήστης ζητήσει σελίδα άλλου ρόλου, εμφανίζεται "Forbidden Action".
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/pages.php';

// 1. Έλεγχος σύνδεσης
Auth::requireLogin();

$roleId   = Auth::roleId();
$menu     = menuForRole($roleId);
$pageKey  = $_GET['page'] ?? 'home';
$status   = 'ok';        // ok | forbidden | not-found

// 2. Έλεγχος ύπαρξης σελίδας και δικαιωμάτων (RBAC)
if (!array_key_exists($pageKey, DASHBOARD_PAGES)) {
    $status = 'not-found';
    http_response_code(404);
} elseif (!Auth::hasRole(DASHBOARD_PAGES[$pageKey]['roles'])) {
    $status = 'forbidden';
    http_response_code(403);
}

$pageTitle = $status === 'ok' ? DASHBOARD_PAGES[$pageKey]['title'] : 'Forbidden Action';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/main.js" defer></script>
</head>
<body class="dashboard-body">
<div class="dashboard">
    <!-- Πλαϊνό μενού -->
    <aside class="sidebar">
        <div class="sidebar-top">
            <a href="index.php" class="brand brand-small">
                <img src="pictures/logo.png" alt="" class="brand-logo" width="36" height="36">
                <span class="brand-text">Βιβλιοθήκη<br><strong>Ραφήνας - Πικερμίου</strong></span>
            </a>
            <button class="nav-toggle" type="button" aria-label="Άνοιγμα μενού" aria-expanded="false" aria-controls="dashboard-nav">
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
            </button>
        </div>

        <nav id="dashboard-nav" class="dashboard-nav main-nav">
            <p class="nav-label">Μενού · <?= e(ROLE_LABELS[$roleId]) ?></p>
            <?php foreach ($menu as $key => $item): ?>
                <a href="dashboard.php?page=<?= e($key) ?>" class="<?= $key === $pageKey ? 'active' : '' ?>">
                    <span class="nav-icon" aria-hidden="true"><?= $item['icon'] ?></span><?= e($item['title']) ?>
                </a>
            <?php endforeach; ?>
            <a href="logout.php" class="nav-logout"><span class="nav-icon" aria-hidden="true">⎋</span>Αποσύνδεση</a>
        </nav>
    </aside>

    <!-- Κύριο περιεχόμενο -->
    <div class="dashboard-main">
        <header class="topbar">
            <h1><?= e($pageTitle) ?></h1>
            <div class="user-chip">
                <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(Auth::username(), 0, 1))) ?></span>
                <span><?= e(Auth::username()) ?></span>
                <span class="role-badge role-<?= $roleId ?>"><?= e(ROLE_LABELS[$roleId]) ?></span>
            </div>
        </header>

        <section class="dashboard-content">
            <?php
            if ($status === 'forbidden') {
                require __DIR__ . '/views/forbidden.php';
            } elseif ($status === 'not-found') {
                require __DIR__ . '/views/not-found.php';
            } else {
                require __DIR__ . '/' . DASHBOARD_PAGES[$pageKey]['view'];
            }
            ?>
        </section>
    </div>
</div>
</body>
</html>
