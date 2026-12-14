/**
 * Άνοιγμα/κλείσιμο του μενού ☰ σε μικρές οθόνες.
 */
function initNavToggle() {
    const toggleButton = document.querySelector('.nav-toggle');
    if (toggleButton === null) {
        return;
    }

    const menu = document.querySelector('#' + toggleButton.getAttribute('aria-controls'));

    toggleButton.addEventListener('click', () => {
        const isOpen = menu.classList.toggle('open');
        toggleButton.classList.toggle('open', isOpen);
        toggleButton.setAttribute('aria-expanded', String(isOpen));
        toggleButton.setAttribute('aria-label', isOpen ? 'Κλείσιμο μενού' : 'Άνοιγμα μενού');
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menu.classList.remove('open');
            toggleButton.classList.remove('open');
            toggleButton.setAttribute('aria-expanded', 'false');
        });
    });
}

document.addEventListener('DOMContentLoaded', initNavToggle);
