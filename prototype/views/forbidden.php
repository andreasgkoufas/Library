<?php
/**
 * Μήνυμα όταν ο χρήστης προσπαθεί να ανοίξει σελίδα άλλου ρόλου.
 */
if (!defined('APP_RUNNING')) { http_response_code(403); exit('Forbidden Action'); }
?>
<div class="message-card message-error" role="alert">
    <p class="message-icon" aria-hidden="true">⛔</p>
    <h2>Forbidden Action</h2>
    <p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα με τον ρόλο <strong><?= e(ROLE_LABELS[Auth::roleId()]) ?></strong>.</p>
    <a href="dashboard.php" class="btn btn-primary">Επιστροφή στο dashboard</a>
</div>
