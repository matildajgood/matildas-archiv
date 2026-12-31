/**
 * Jede Mappe mit Arbeiten hat ein <dialog>. Darin stehen alle Arbeiten der
 * Mappe, sichtbar ist immer nur eine. Ohne JavaScript führt der Link einer
 * Arbeit auf ihre eigene Seite.
 *
 * Beim Öffnen ändert sich die Adresse zu der der Arbeit. So kann man sie
 * kopieren, und die Zurück-Taste schliesst das Overlay.
 */
const pageTitle = document.title;

const findWork = (id) => id && document.getElementById(id);
const getOpenDialog = () => document.querySelector('dialog[open]:not(.is-closing)');
const getWorks = (dialog) => [...dialog.querySelectorAll('.work-detail')];

// -> Eine Arbeit anzeigen und, falls nötig, das Overlay öffnen
function showWork(work) {
    const dialog = work.closest('dialog');
    getWorks(dialog).forEach((other) => { other.hidden = other !== work; });
    dialog.setAttribute('aria-labelledby', work.querySelector('.title').id);
    dialog.classList.remove('is-closing');
    if (!dialog.open) {
        const scrollbar = window.innerWidth - document.documentElement.clientWidth;
        document.documentElement.style.setProperty('--scrollbar', `${scrollbar}px`);
        dialog.showModal();
    }
    // Oben anfangen: am Desktop scrollt der Inhalt, am Handy das ganze Overlay
    dialog.scrollTop = 0;
    dialog.querySelector('.overlay-content').scrollTop = 0;
    document.title = `${work.querySelector('.title').textContent} – ${pageTitle}`;
}

// -> Overlay ausblenden und danach schliessen
async function hideDialog(dialog) {
    dialog.classList.add('is-closing');
    document.title = pageTitle;
    await Promise.allSettled(dialog.getAnimations().map((animation) => animation.finished));
    if (dialog.classList.contains('is-closing')) {
        dialog.classList.remove('is-closing');
        dialog.close();
    }
}

// -> Schliessen geht über «Zurück», damit die Adresse wieder stimmt
function requestClose() {
    if (history.state?.work) {
        history.back();
    } else if (getOpenDialog()) {
        hideDialog(getOpenDialog());
    }
}

// -> Zur nächsten oder vorherigen Arbeit derselben Mappe
function step(dialog, direction) {
    const works = getWorks(dialog);
    if (works.length < 2) {
        return;
    }
    const current = works.findIndex((work) => !work.hidden);
    const next = works[(current + direction + works.length) % works.length];
    showWork(next);
    history.replaceState({ work: next.id }, '', next.dataset.url);
}

// Klick auf eine Arbeit. Mit Cmd oder Ctrl öffnet sich wie gewohnt ein neuer Tab.
document.querySelectorAll('a[data-work]').forEach((link) => {
    link.addEventListener('click', (event) => {
        const work = findWork(link.dataset.work);
        if (!work || event.metaKey || event.ctrlKey || event.shiftKey) {
            return;
        }
        event.preventDefault();
        link.focus({ preventScroll: true });
        showWork(work);
        history.pushState({ work: work.id }, '', link.href);
    });
});

document.querySelectorAll('dialog.overlay').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
        const button = event.target.closest('[data-action]');
        if (button?.dataset.action === 'previous') {
            step(dialog, -1);
        } else if (button?.dataset.action === 'next') {
            step(dialog, 1);
        } else if (button || !event.target.closest('.overlay-panel')) {
            // Knopf «Schliessen», eigener Reiter oder Klick neben das Overlay
            requestClose();
        }
    });
    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            step(dialog, -1);
        } else if (event.key === 'ArrowRight') {
            step(dialog, 1);
        } else if (event.key === 'Escape') {
            event.preventDefault();
            requestClose();
        }
    });
    // Schliessen über das System, zum Beispiel die Zurück-Geste am Handy
    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        requestClose();
    });
});

// -> Zurück und Vorwärts im Browser
window.addEventListener('popstate', () => {
    const work = findWork(history.state?.work);
    const dialog = getOpenDialog();
    if (work) {
        showWork(work);
    } else if (dialog) {
        hideDialog(dialog);
    }
});
