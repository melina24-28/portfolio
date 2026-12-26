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

// -> Farbe am oberen Rand eines Bildes: Durchschnitt der dunkleren Hälfte, damit sie nicht zu blass wird
const getTopColor = (image) => {
    const box = image.getBoundingClientRect();
    // -> Nur der sichtbare Ausschnitt zählt (object-fit: cover)
    const scale = Math.max(box.width / image.naturalWidth, box.height / image.naturalHeight);
    const width = box.width / scale;
    const height = box.height / scale;
    const canvas = document.createElement('canvas');
    canvas.width = 60;
    canvas.height = 1;
    const context = canvas.getContext('2d');
    context.drawImage(image, (image.naturalWidth - width) / 2, (image.naturalHeight - height) / 2, width, height * 0.03, 0, 0, 60, 1);
    const data = context.getImageData(0, 0, 60, 1).data;
    // -> Durchsichtig heisst: Das Bild war noch nicht bereit
    if (data[3] < 255) {
        return '';
    }
    const pixels = Array.from({ length: 60 }, (_, index) => [...data.slice(index * 4, index * 4 + 3)])
        .sort((a, b) => (a[0] + a[1] + a[2]) - (b[0] + b[1] + b[2]))
        .slice(0, 30);
    // -> Die Unterseiten dunkeln das Bild ab, die Farbe muss gleich dunkel sein
    const brightness = parseFloat(getComputedStyle(image).filter.match(/brightness\(([\d.]+)/)?.[1] ?? 1);
    const color = [0, 1, 2].map((channel) => (
        Math.round(pixels.reduce((sum, pixel) => sum + pixel[channel], 0) / pixels.length * brightness)
    ));
    return `rgb(${color.join(' ')})`;
};

// -> Farbe ausserhalb der Seite: oben wie das erste Modul, unten wie der Footer
const page = document.querySelector('[data-page]');
if (page) {
    const first = page.querySelector(':scope > [data-module]:first-child');
    const image = first?.querySelector(':scope > .image');
    let imageColor = '';
    const updateColor = () => {
        const isTop = window.scrollY < (document.documentElement.scrollHeight - window.innerHeight) / 2;
        document.body.style.backgroundColor = isTop ? imageColor || getComputedStyle(first ?? page).backgroundColor : '';
    };
    window.addEventListener('scroll', updateColor, { passive: true });
    window.addEventListener('resize', updateColor);
    // -> Nochmals nach dem Laden, weil Safari das Skript vor dem CSS ausführen kann
    window.addEventListener('load', async () => {
        updateColor();
        if (!image) {
            return;
        }
        try {
            // -> Warten, bis das Bild fertig aufbereitet ist, sonst ist die Farbe schwarz
            await image.decode();
            for (let attempt = 0; attempt < 10 && !imageColor; attempt++) {
                imageColor = getTopColor(image);
                if (!imageColor) {
                    await new Promise((resolve) => setTimeout(resolve, 200));
                }
            }
            first.style.setProperty('--top-color', imageColor);
            updateColor();
        } catch {
            // -> Kein lesbares Bild: Es bleibt bei der Farbe des Moduls
        }
    });
    updateColor();
}

// -> Wörter in Titeln werden nie getrennt: Ist ein einzelnes Wort zu breit, wird die Schrift kleiner
const fitTitles = () => {
    document.querySelectorAll('.title, .section-title').forEach((title) => {
        title.style.fontSize = '';
        const style = getComputedStyle(title.parentElement);
        const available = title.parentElement.clientWidth - parseFloat(style.paddingLeft) - parseFloat(style.paddingRight);
        const range = document.createRange();
        range.selectNodeContents(title);
        const widest = Math.max(0, ...[...range.getClientRects()].map((box) => box.width));
        if (available > 0 && widest > available + 1) {
            title.style.fontSize = `${parseFloat(getComputedStyle(title).fontSize) * available / widest * 0.99}px`;
        }
    });
};
let titleWidth = window.innerWidth;
window.addEventListener('resize', () => {
    if (window.innerWidth !== titleWidth) {
        titleWidth = window.innerWidth;
        fitTitles();
    }
});
// -> Erst messen, wenn CSS und Schriften geladen sind
window.addEventListener('load', () => document.fonts.ready.then(fitTitles));

// -> Animationen beim Scrollen, nicht für Personen mit der Einstellung "Bewegung reduzieren"
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    // -> Texte, Bilder und Blumen fliegen hinein, sobald man sie erreicht, in beide Scrollrichtungen
    const targets = document.querySelectorAll(`
        [data-module]:not([data-module^="hero"]) :is(
            .section-label, .section-title, .text-columns, .head > .text, .filters,
            .content > .button, .arrow-link, [data-teaser], .flower, .flower-top
        ),
        [data-module="text_image"] > .media,
        [data-module="skills"] .item,
        [data-module="gallery"] .item,
        [data-module="cta"] > .button,
        [data-module="hero_front"] :is(.subline, .title, .bottom),
        [data-module="hero_sub"] :is(.subline, .line, .bottom, .flower-left, .flower-right),
        [data-page="project"] > .detail > .intro :is(.heading, .lead, .image, .flower-top),
        [data-page="project"] > .detail > .body > *
    `);
    // -> Verstecken, sobald ein Element ganz ausserhalb des Bildschirms ist, damit es beim nächsten Mal wieder hineinfliegt
    const resetIfOutside = (target) => {
        const box = target.getBoundingClientRect();
        if (box.bottom <= 0 || box.top >= window.innerHeight) {
            target.classList.add('reveal');
        }
    };
    const leaveObserver = new IntersectionObserver((entries) => {
        entries.forEach(({ target, isIntersecting }) => {
            // -> Eine laufende Animation nicht unterbrechen
            if (!isIntersecting && !target.classList.contains('is-visible')) {
                resetIfOutside(target);
            }
        });
    });
    const enterObserver = new IntersectionObserver((entries) => {
        const entering = entries.filter(({ target, isIntersecting }) => (
            isIntersecting && target.classList.contains('reveal') && !target.classList.contains('is-visible')
        ));
        entering.forEach(({ target, boundingClientRect }, index) => {
            // -> Beim Hochscrollen kommen die Elemente von oben, das unterste zuerst
            const isFromAbove = boundingClientRect.top < 40;
            const position = isFromAbove ? entering.length - 1 - index : index;
            // -> Was gleichzeitig erscheint, kommt leicht versetzt nacheinander
            target.style.setProperty('--delay', `${Math.min(position, 6) * 0.09}s`);
            target.classList.toggle('from-above', isFromAbove);
            target.classList.add('is-visible');
        });
    }, { rootMargin: '-40px 0px -10% 0px' });
    targets.forEach((target) => {
        // -> Was beim Laden schon sichtbar ist, bleibt sichtbar
        resetIfOutside(target);
        leaveObserver.observe(target);
        enterObserver.observe(target);
        target.addEventListener('animationend', (event) => {
            if (event.target === target) {
                target.classList.remove('reveal', 'is-visible', 'from-above');
                resetIfOutside(target);
            }
        });
    });

    // -> Zeitstrahl vorbereiten: Bei welchem Anteil der Linie wird welche Station erreicht?
    const isMobile = window.matchMedia('(max-width: 1024px)');
    const timelines = [...document.querySelectorAll('[data-module="timeline"] .canvas')].map((canvas) => {
        const path = canvas.querySelector('.line .reveal-path');
        const length = path.getTotalLength();
        const stations = [...canvas.querySelectorAll('.station')].map((element, index) => {
            const y = Number(element.style.getPropertyValue('--y'));
            let share = 0;
            while (index > 0 && share < 1 && path.getPointAtLength(share * length).y < y - 2) {
                share += 0.005;
            }
            return { element, share };
        });
        canvas.classList.add('is-drawing');
        return { canvas, stations, paths: canvas.querySelectorAll('.reveal-path'), end: canvas.querySelector('.end'), progress: 0 };
    });
    const flowers = document.querySelectorAll('.flower, .flower-top, .flower-left, .flower-right');
    let isRunning = false;
    let lastTime = 0;
    const update = (time) => {
        // -> Gleiches Tempo auf schnellen und langsamen Bildschirmen
        const step = 1 - Math.exp(-Math.max(16, time - lastTime) / 130);
        lastTime = time;
        const height = window.innerHeight;
        let isMoving = false;
        // -> Zuerst alles messen, dann alles ändern, damit das Scrollen flüssig bleibt
        const spins = [...flowers].map((flower) => {
            const box = flower.getBoundingClientRect();
            return (height / 2 - box.top - box.height / 2) / height * 110;
        });
        const isAtEnd = window.scrollY + height >= document.documentElement.scrollHeight - 2;
        const goals = timelines.map(({ canvas }) => {
            const box = canvas.getBoundingClientRect();
            // -> Die Spitze der Linie bleibt etwa auf drei Vierteln der Bildschirmhöhe
            return isAtEnd ? 1 : Math.min(1, Math.max(0, (height * 0.75 - box.top) / box.height));
        });
        const limits = timelines.map(({ canvas, stations }) => stations.map(({ element, share }) => (
            isMobile.matches ? element.offsetTop / canvas.offsetHeight : share
        )));
        flowers.forEach((flower, index) => {
            flower.style.setProperty('--spin', `${spins[index].toFixed(1)}deg`);
        });
        timelines.forEach((timeline, index) => {
            // -> Die Linie holt den Scrollstand weich ein, beim Hochscrollen läuft sie zurück
            const rest = goals[index] - timeline.progress;
            timeline.progress = Math.abs(rest) < 0.002 ? goals[index] : timeline.progress + rest * step;
            isMoving = isMoving || timeline.progress !== goals[index];
            timeline.paths.forEach((path) => {
                path.style.strokeDashoffset = 101 - timeline.progress * 101;
            });
            timeline.stations.forEach(({ element }, station) => {
                element.classList.toggle('is-reached', timeline.progress > 0 && timeline.progress >= limits[index][station]);
            });
            timeline.end?.classList.toggle('is-reached', timeline.progress > 0.97);
        });
        isRunning = isMoving;
        if (isMoving) {
            requestAnimationFrame(update);
        }
    };
    const requestUpdate = () => {
        if (!isRunning) {
            isRunning = true;
            // -> Nach einer Pause nicht springen, sondern weich beginnen
            lastTime = performance.now();
            requestAnimationFrame(update);
        }
    };
    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', requestUpdate);
    requestUpdate();
}
