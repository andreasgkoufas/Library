<?php
/**
 * Δημόσια αρχική σελίδα της βιβλιοθήκης.
 * Πληροφορίες (κείμενο, εικόνες), χάρτης με τη θέση και επιλογές Σύνδεσης/Εγγραφής.
 */
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Αρχική';

// Leaflet.js (εξωτερική βιβλιοθήκη JavaScript για τον χάρτη) από CDN
$extraHead = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">'
           . '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>';
$extraJs = ['assets/js/map.js'];

require __DIR__ . '/includes/header.php';
?>

<!-- Κεντρική ενότητα (hero) -->
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-card">
            <p class="eyebrow">Καλώς ήρθατε</p>
            <h1>Ένα βιβλίο, μια γειτονιά</h1>
            <p class="lead">
                Η Δημοτική Βιβλιοθήκη Ραφήνας - Πικερμίου είναι ανοιχτή σε όλους τους κατοίκους
                της περιοχής. Δανειστείτε βιβλία, μελετήστε στο αναγνωστήριο και συμμετέχετε
                στις εκδηλώσεις μας.
            </p>
            <div class="hero-actions">
                <?php if (Auth::isLoggedIn()): ?>
                    <a href="dashboard.php" class="btn btn-primary btn-lg">Μετάβαση στο dashboard</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-primary btn-lg">Γίνετε μέλος</a>
                    <a href="login.php" class="btn btn-soft btn-lg">Σύνδεση</a>
                <?php endif; ?>
            </div>
        </div>
        <img src="pictures/hero.jpg" alt="Το αναγνωστήριο της βιβλιοθήκης" class="hero-image" width="900" height="600">
    </div>
</section>

<!-- Η βιβλιοθήκη -->
<section id="about" class="section">
    <div class="container two-col">
        <div>
            <h2>Η βιβλιοθήκη μας</h2>
            <p>
                Η βιβλιοθήκη λειτουργεί στο Πικέρμι και εξυπηρετεί όλο τον Δήμο Ραφήνας - Πικερμίου.
                Η συλλογή της περιλαμβάνει ελληνική και ξένη λογοτεχνία, παιδικά βιβλία, βιβλία
                γνώσεων και υλικό για την ιστορία της περιοχής.
            </p>
            <p>
                Η βιβλιοθήκη φιλοξενεί και ειδική συλλογή για την ιστορία του Πικερμίου, γνωστού
                διεθνώς ως «Ακρόπολη της Παλαιοντολογίας». Εκεί θα βρείτε βιβλία και υλικό για τα
                απολιθώματα που βρέθηκαν στη ρεματιά του, ηλικίας περίπου 7 εκατομμυρίων ετών, όπως
                το γιγάντιο δεινοθήριο. Στη μόνιμη έκθεση της βιβλιοθήκης μπορείτε επίσης να δείτε
                από κοντά πραγματικά απολιθώματα από την περιοχή.
            </p>
        </div>
        <img src="pictures/shelves.jpg" alt="Ράφια με βιβλία" class="rounded-image" width="800" height="600">
    </div>
</section>

<!-- Υπηρεσίες -->
<section id="services" class="section section-alt">
    <div class="container">
        <h2>Τι προσφέρουμε</h2>
        <div class="card-grid">
            <article class="info-card">
                <img src="pictures/lending.jpg" alt="Βιβλία προς δανεισμό" width="600" height="400">
                <h3>Δανεισμός βιβλίων</h3>
                <p>Δανειστείτε έως 3 βιβλία για 15 ημέρες, με δυνατότητα ανανέωσης.</p>
            </article>
            <article class="info-card">
                <img src="pictures/reading-room.jpg" alt="Αναγνωστήριο" width="600" height="400">
                <h3>Αναγνωστήριο</h3>
                <p>Ήσυχος χώρος μελέτης με δωρεάν Wi-Fi για μαθητές και φοιτητές.</p>
            </article>
            <article class="info-card">
                <img src="pictures/kids.jpg" alt="Παιδική γωνιά" width="600" height="400">
                <h3>Παιδική γωνιά</h3>
                <p>Παιδικά βιβλία και παραμύθια για μικρούς αναγνώστες.</p>
            </article>
        </div>
    </div>
</section>

<!-- Ωράριο και χάρτης -->
<section id="location" class="section">
    <div class="container two-col two-col-map">
        <div>
            <h2>Πού θα μας βρείτε</h2>
            <p>Κοινότητα Πικερμίου, Δήμος Ραφήνας - Πικερμίου, <span class="nowrap">Τ.Κ. 190 09</span></p>

            <h3>Ωράριο λειτουργίας</h3>
            <table class="hours">
                <tr><th>Δευτέρα - Παρασκευή</th><td>09:00 - 20:00</td></tr>
                <tr><th>Σάββατο</th><td>10:00 - 14:00</td></tr>
                <tr><th>Κυριακή</th><td>Κλειστά</td></tr>
            </table>
        </div>
        <!-- Ο χάρτης φορτώνεται από το assets/js/map.js. Οι συντεταγμένες έρχονται από το config.php -->
        <div id="library-map" class="map"
             data-lat="<?= e((string) LIBRARY_LAT) ?>"
             data-lng="<?= e((string) LIBRARY_LNG) ?>"
             data-title="<?= e(APP_NAME) ?>"
             role="region" aria-label="Χάρτης με τη θέση της βιβλιοθήκης"></div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
