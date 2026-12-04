// Checks a new password while it is typed, and whether the confirmation matches it.
(() => {
    const rules = [
        ['At least 8 characters', value => value.length >= 8],
        ['One uppercase letter', value => /[A-Z]/.test(value)],
        ['One lowercase letter', value => /[a-z]/.test(value)],
        ['One number', value => /[0-9]/.test(value)],
        ['One special character (such as @ # $ !)', value => /[^A-Za-z0-9]/.test(value)],
    ];

    function hintFor(input) {
        const field = input.closest('.field');
        let hint = field.querySelector('.pw-hint');
        if (!hint) {
            hint = document.createElement('ul');
            hint.className = 'pw-hint';
            hint.setAttribute('aria-live', 'polite');
            field.append(hint);
        }
        return hint;
    }

    function show(input, lines) {
        hintFor(input).replaceChildren(...lines.map(([text, ok]) => {
            const item = document.createElement('li');
            item.className = ok ? 'is-ok' : 'is-bad';
            item.textContent = (ok ? '✓ ' : '✗ ') + text;
            return item;
        }));
    }

    // Delegated, so it still works after the admin pages are swapped in without a reload.
    document.addEventListener('input', event => {
        const form = event.target.closest('form');
        const password = form?.querySelector('[data-password-rules]');
        const confirm = form?.querySelector('[data-password-match]');
        if (!password || !confirm || (event.target !== password && event.target !== confirm)) return;

        const results = rules.map(([text, test]) => [text, test(password.value)]);
        password.setCustomValidity(results.every(([, ok]) => ok) ? '' : 'The password does not meet all the conditions.');
        if (event.target === password) show(password, results);

        const same = confirm.value === password.value;
        confirm.setCustomValidity(same ? '' : 'The passwords do not match.');
        if (confirm.value) show(confirm, [[same ? 'Passwords match' : 'Passwords do not match', same]]);
        else confirm.closest('.field').querySelector('.pw-hint')?.remove();
    });
})();
