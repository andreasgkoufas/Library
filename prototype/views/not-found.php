<?php
/**
 * Μήνυμα όταν η σελίδα δεν υπάρχει.
 */
if (!defined('APP_RUNNING')) { http_response_code(403); exit('Forbidden Action'); }
?>
<div class="message-card" role="alert">
    <p class="message-icon" aria-hidden="true">?</p>
    <h2>Η σελίδα δεν βρέθηκε</h2>
    <p>Η σελίδα που ζητήσατε δεν υπάρχει.</p>
    <a href="dashboard.php" class="btn btn-primary">Επιστροφή στο dashboard</a>
</div>
