import { scrollToY } from './motion.js';

// Alle Mappen, die auf- und zugehen. Kontakt gehört nicht dazu, die ist immer offen.
const folders = [...document.querySelectorAll('.folder:has(> button.folder-tab)')];

const getTab = (folder) => folder.querySelector('.folder-tab');
const isOpen = (folder) => folder.hasAttribute('data-open');
const getOpenFolder = () => folders.find(isOpen);

function setOpen(folder, open) {
    folder.toggleAttribute('data-open', open);
    getTab(folder).setAttribute('aria-expanded', String(open));
}

// -> So scrollen, dass der Reiter der Mappe oben sichtbar ist
function scrollToFolder(folder, animate) {
    const margin = parseFloat(getComputedStyle(folder).scrollMarginTop);
    scrollToY(() => folder.getBoundingClientRect().top + window.scrollY - margin, animate);
}

// -> Eine Mappe öffnen, dabei geht die vorher offene zu
function openFolder(folder, animate = true) {
    folders.forEach((other) => setOpen(other, other === folder));
    scrollToFolder(folder, animate);
}

function closeFolder(folder) {
    setOpen(folder, false);
    // Ist der Reiter nicht mehr zu sehen, zurück zu ihm scrollen
    if (getTab(folder).getBoundingClientRect().top < 0) {
        scrollToFolder(folder);
    }
}

folders.forEach((folder) => {
    setOpen(folder, false);
    folder.addEventListener('click', (event) => {
        if (!isOpen(folder)) {
            // Geschlossene Mappe: ein Klick irgendwo auf die Fläche öffnet sie
            openFolder(folder);
        } else if (event.target.closest('.folder-tab')) {
            // Offene Mappe: nur der eigene Reiter schliesst sie
            closeFolder(folder);
        }
    });
});

// -> Esc schliesst die offene Mappe (ein offenes Overlay schliesst sich zuerst selbst)
document.addEventListener('keydown', (event) => {
    const folder = getOpenFolder();
    if (event.key !== 'Escape' || !folder || document.querySelector('dialog[open]')) {
        return;
    }
    if (folder.contains(document.activeElement)) {
        getTab(folder).focus({ preventScroll: true });
    }
    closeFolder(folder);
});

// -> Zu einer Sprungmarke wie #produktionen gehen
function goToHash(hash, animate) {
    const target = hash && document.getElementById(decodeURIComponent(hash.slice(1)));
    if (!target) {
        return false;
    }
    if (folders.includes(target)) {
        openFolder(target, animate);
    } else {
        scrollToFolder(target, animate);
    }
    return true;
}

// -> Links im Menü öffnen die passende Mappe, «Matilda Good» führt nach oben
document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');
    if (!link || event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey) {
        return;
    }
    if (link.origin !== location.origin || link.pathname !== location.pathname) {
        return;
    }
    if (link.hash ? goToHash(link.hash) : link.matches('.logo')) {
        event.preventDefault();
        history.replaceState(history.state, '', link.hash || location.pathname);
        if (!link.hash) {
            scrollToY(() => 0);
        }
    }
});

window.addEventListener('hashchange', () => goToHash(location.hash));

// -> Beim Laden mit Sprungmarke ist die Mappe schon offen
goToHash(location.hash, false);

// Erst jetzt dürfen sich die Mappen bewegen, damit beim Laden nichts zuckt
requestAnimationFrame(() => requestAnimationFrame(() => {
    document.documentElement.classList.add('is-ready');
}));
