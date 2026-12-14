<?php
/**
 * Κοινό υποσέλιδο των δημόσιων σελίδων.
 */
if (!defined('APP_RUNNING')) { http_response_code(403); exit('Forbidden Action'); }
?>
</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <div>
            <strong><?= e(APP_NAME) ?></strong>
            <p>Πικέρμι, Δήμος Ραφήνας - Πικερμίου, <span class="nowrap">Τ.Κ. 190 09</span></p>
        </div>
    </div>
</footer>
</body>
</html>
