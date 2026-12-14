/**
 * map.js
 * Δημιουργεί τον χάρτη της αρχικής σελίδας με τη βιβλιοθήκη Leaflet.js
 * και προσθέτει marker στη θέση της βιβλιοθήκης.
 *
 * Οι συντεταγμένες διαβάζονται από τα γνωρίσματα data-lat / data-lng
 * του στοιχείου #library-map, που τα γράφει η PHP από το config.php.
 */

/**
 * Αρχικοποίηση του χάρτη.
 */
function initMap() {
    const mapElement = document.querySelector('#library-map');

    // Αν η σελίδα δεν έχει χάρτη ή δεν φορτώθηκε η Leaflet, δεν κάνουμε τίποτα
    if (mapElement === null) {
        return;
    }
    if (typeof L === 'undefined') {
        mapElement.textContent = 'Ο χάρτης δεν είναι διαθέσιμος αυτή τη στιγμή.';
        mapElement.classList.add('map-error');
        return;
    }

    const lat = parseFloat(mapElement.dataset.lat);
    const lng = parseFloat(mapElement.dataset.lng);
    const title = mapElement.dataset.title;

    // Δημιουργία χάρτη με κέντρο τη βιβλιοθήκη
    const map = L.map(mapElement, { scrollWheelZoom: false }).setView([lat, lng], 15);

    // Πλακίδια (tiles) χάρτη από το OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    // Marker με αναδυόμενο παράθυρο (popup)
    const marker = L.marker([lat, lng]).addTo(map);
    marker.bindPopup(`<strong>${title}</strong><br>Πικέρμι, Τ.Κ. 190 09`).openPopup();
}

document.addEventListener('DOMContentLoaded', initMap);
