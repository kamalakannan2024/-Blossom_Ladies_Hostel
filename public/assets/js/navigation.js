(() => {
    const view = document.querySelector('[data-spa-view]');
    const nav = document.querySelector('[data-spa-nav]');

    if (!view || !nav) return;

    const viewSelector = `[data-spa-view="${view.dataset.spaView}"]`;
    const navSelector = `[data-spa-nav="${nav.dataset.spaNav}"]`;
    let activeRequest = null;
    let loadedPath = window.location.pathname + window.location.search;

    async function navigate(url, addHistoryEntry) {
        if (activeRequest) activeRequest.abort();

        const request = new AbortController();
        activeRequest = request;

        try {
            const response = await fetch(url.href, {
                credentials: 'same-origin',
                signal: request.signal,
            });

            if (request !== activeRequest) return;
            if (!response.ok) throw new Error(`Navigation request failed (${response.status}).`);

            const html = await response.text();
            if (request !== activeRequest) return;

            const nextDocument = new DOMParser().parseFromString(html, 'text/html');
            const nextView = nextDocument.querySelector(viewSelector);
            const nextNav = nextDocument.querySelector(navSelector);

            if (!nextView || !nextNav) {
                window.location.assign(url.href);
                return;
            }

            view.innerHTML = nextView.innerHTML;
            nav.innerHTML = nextNav.innerHTML;
            document.title = nextDocument.title;

            const mobileToggle = document.getElementById('nav-toggle');
            if (mobileToggle) mobileToggle.checked = false;

            if (addHistoryEntry) window.history.pushState({}, '', url.href);

            loadedPath = url.pathname + url.search;
            view.focus();

            const target = url.hash && document.getElementById(decodeURIComponent(url.hash.slice(1)));
            if (target) target.scrollIntoView();
            else window.scrollTo(0, 0);
        } catch (error) {
            if (error.name === 'AbortError') return;

            console.error('In-app navigation failed; loading the page normally.', error);
            window.location.assign(url.href);
        } finally {
            if (request === activeRequest) activeRequest = null;
        }
    }

    document.addEventListener('click', event => {
        if (event.defaultPrevented || event.button !== 0
            || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        const link = event.target.closest('a[href]');
        if (!link || link.hasAttribute('data-spa-ignore')
            || link.hasAttribute('download')
            || (link.target && link.target !== '_self')) return;

        const url = new URL(link.href, window.location.href);
        if (url.origin !== window.location.origin
            || (url.pathname === window.location.pathname
                && url.search === window.location.search
                && url.hash)) return;

        event.preventDefault();
        navigate(url, true);
    });

    window.addEventListener('popstate', () => {
        // Back/forward over a #hash on the same page is handled by the browser.
        if (window.location.pathname + window.location.search === loadedPath) return;
        navigate(new URL(window.location.href), false);
    });
})();
