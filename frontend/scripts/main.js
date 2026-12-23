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
