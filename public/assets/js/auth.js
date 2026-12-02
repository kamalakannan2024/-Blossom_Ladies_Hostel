// Adds a show/hide button to every password box on the sign-in pages.
document.querySelectorAll('.auth-card input[type="password"]').forEach(input => {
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
});
