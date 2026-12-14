<?php
/**
 * Αρχική σελίδα του dashboard (κοινή για όλους τους ρόλους).
 * Εμφανίζει καλωσόρισμα και συντομεύσεις προς τις σελίδες του ρόλου.
 */
if (!defined('APP_RUNNING')) { http_response_code(403); exit('Forbidden Action'); }
?>
<div class="welcome-card">
    <h2>Καλώς ήρθατε, <?= e(Auth::username()) ?>!</h2>
    <p>Έχετε συνδεθεί ως <strong><?= e(ROLE_LABELS[Auth::roleId()]) ?></strong>. Επιλέξτε μια ενότητα για να συνεχίσετε.</p>
</div>

<div class="shortcut-grid">
    <?php foreach ($menu as $key => $item): ?>
        <?php if ($key === 'home') { continue; } ?>
        <a class="shortcut" href="dashboard.php?page=<?= e($key) ?>">
            <span class="shortcut-icon" aria-hidden="true"><?= $item['icon'] ?></span>
            <span><?= e($item['title']) ?></span>
        </a>
    <?php endforeach; ?>
</div>
