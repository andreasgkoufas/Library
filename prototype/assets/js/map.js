/**
 * Χάρτης Leaflet με marker στη θέση της βιβλιοθήκης.
 * Οι συντεταγμένες έρχονται από τα data-lat / data-lng του #library-map.
 */
function initMap() {
    const mapElement = document.querySelector('#library-map');

    // Η Leaflet φορτώνεται από CDN, οπότε μπορεί να λείπει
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

    const map = L.map(mapElement, { scrollWheelZoom: false }).setView([lat, lng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    const marker = L.marker([lat, lng]).addTo(map);
    marker.bindPopup(`<strong>${title}</strong><br>Πικέρμι, Τ.Κ. 190 09`).openPopup();
}

document.addEventListener('DOMContentLoaded', initMap);
