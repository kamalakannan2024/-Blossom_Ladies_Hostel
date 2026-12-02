(() => {
    const links = [...document.querySelectorAll('.site-nav a[href*="#"]')];
    const toggle = document.getElementById('nav-toggle');
    const sections = links
        .map(link => document.getElementById(link.hash.slice(1)))
        .filter(Boolean);

    if (!sections.length) return;

    function mark(id) {
        links.forEach(link => {
            if (link.hash === `#${id}`) link.setAttribute('aria-current', 'page');
            else link.removeAttribute('aria-current');
        });
    }

    // Close the phone menu after choosing an item.
    links.forEach(link => link.addEventListener('click', () => {
        if (toggle) toggle.checked = false;
    }));

    // Underline the menu item for the section being read.
    function update() {
        const line = (document.querySelector('.site-header')?.offsetHeight || 0) + window.innerHeight * 0.25;
        let current = sections[0];
        sections.forEach(section => {
            if (section.getBoundingClientRect().top <= line) current = section;
        });
        if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) {
            current = sections[sections.length - 1];
        }
        mark(current.id);
    }

    let queued = false;
    window.addEventListener('scroll', () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(() => { queued = false; update(); });
    }, { passive: true });
    window.addEventListener('resize', update);
    update();
})();
