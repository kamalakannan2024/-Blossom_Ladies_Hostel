// Keeps the phone menu just under the sticky header, wherever the page is scrolled.
(() => {
    const header = document.querySelector('.admin .topbar');
    if (!header) return;

    const place = () => {
        const bottom = header.getBoundingClientRect().height + (parseFloat(getComputedStyle(header).top) || 0);
        document.documentElement.style.setProperty('--menu-top', Math.round(bottom + 8) + 'px');
    };

    place();
    window.addEventListener('resize', place);
    if ('ResizeObserver' in window) new ResizeObserver(place).observe(header);
})();
