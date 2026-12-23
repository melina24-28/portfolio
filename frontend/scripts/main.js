// -> Projekte nach Kategorie filtern (Modul "Alle Projekte mit Filter")
document.querySelectorAll('[data-module="projects_filter"]').forEach((module) => {
    const buttons = module.querySelectorAll('[data-filter]');
    const projects = module.querySelectorAll('[data-categories]');
    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.filter;
            // -> Den angeklickten Button als aktiv markieren
            buttons.forEach((item) => {
                item.setAttribute('aria-pressed', String(item === button));
            });
            // -> Projekte ohne passende Kategorie ausblenden, ein leerer Filter zeigt alle
            projects.forEach((project) => {
                const categories = project.dataset.categories.split(' ');
                project.hidden = filter !== '' && !categories.includes(filter);
            });
        });
    });
});

// -> Bilder gross anzeigen und durchblättern (Modul "Galerie")
document.querySelectorAll('[data-module="gallery"]').forEach((module) => {
    const items = [...module.querySelectorAll('.item')];
    const lightbox = module.querySelector('.lightbox');
    const large = module.querySelector('.large');
    const counter = module.querySelector('.counter');
    let current = 0;
    // -> Bei einem einzigen Bild gibt es nichts zu blättern
    module.querySelectorAll('.previous, .next, .counter').forEach((element) => {
        element.hidden = items.length < 2;
    });
    const show = (index) => {
        // -> Nach dem letzten Bild geht es wieder von vorne los
        current = (index + items.length) % items.length;
        const item = items[current];
        // -> Die Masse aus der Galerie geben, damit das Bild beim Laden nicht springt
        large.width = item.dataset.width;
        large.height = item.dataset.height;
        large.src = item.href;
        large.alt = item.querySelector('.image').alt;
        counter.textContent = `${current + 1} / ${items.length}`;
    };
    items.forEach((item, index) => {
        item.addEventListener('click', (event) => {
            event.preventDefault();
            show(index);
            lightbox.showModal();
        });
    });
    module.querySelector('.previous').addEventListener('click', () => show(current - 1));
    module.querySelector('.next').addEventListener('click', () => show(current + 1));
    module.querySelector('.close').addEventListener('click', () => lightbox.close());
    // -> Ein Klick neben das Bild schliesst die Grossansicht
    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) {
            lightbox.close();
        }
    });
    lightbox.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            show(current - 1);
        }
        if (event.key === 'ArrowRight') {
            show(current + 1);
        }
    });
    // -> Beim Schliessen leeren, damit nicht kurz das alte Bild erscheint
    lightbox.addEventListener('close', () => large.removeAttribute('src'));
});
