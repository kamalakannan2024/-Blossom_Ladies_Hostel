// Adds a show/hide button to every password box on the sign-in pages and in the admin panel.
(() => {
    function addToggle(input) {
        if (input.parentNode.classList.contains('pw-wrap')) return;
        const wrap = document.createElement('div');
        wrap.className = 'pw-wrap';
        input.parentNode.insertBefore(wrap, input);
        wrap.appendChild(input);

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'pw-toggle';
        button.setAttribute('aria-label', 'Show password');
        button.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.classList.toggle('is-on', show);
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
        wrap.appendChild(button);
    }

    const addAll = () => document.querySelectorAll('.auth-card input[type="password"], .admin .main input[type="password"]').forEach(addToggle);
    addAll();

    // Admin pages are swapped in without a reload, so watch for new password boxes.
    const view = document.querySelector('[data-spa-view]');
    if (view) new MutationObserver(addAll).observe(view, { childList: true });
})();
