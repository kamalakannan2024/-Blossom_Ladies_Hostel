// In-app confirmation popup for any form with data-confirm, used instead of the browser's own box.
(() => {
    const dialog = document.createElement('dialog');
    dialog.className = 'confirm-popup';
    dialog.setAttribute('aria-labelledby', 'confirm-popup-message');
    dialog.innerHTML = '<p id="confirm-popup-message"></p>'
        + '<div><button type="button" class="btn btn-outline" data-answer="no" autofocus>Cancel</button>'
        + '<button type="button" class="btn" data-answer="yes"></button></div>';
    document.body.append(dialog);

    const message = dialog.querySelector('p');
    const accept = dialog.querySelector('[data-answer="yes"]');
    let pendingForm = null;

    // Delegated, so it still works after the admin pages are swapped in without a reload.
    document.addEventListener('submit', event => {
        const form = event.target.closest('form[data-confirm]');
        if (!form) return;
        event.preventDefault();
        pendingForm = form;
        message.textContent = form.dataset.confirm;
        accept.textContent = form.dataset.confirmButton || 'Yes';
        dialog.showModal();
    });

    dialog.addEventListener('click', event => {
        const answer = event.target.closest('[data-answer]')?.dataset.answer;
        if (!answer && event.target !== dialog) return;
        dialog.close();
        if (answer === 'yes') pendingForm?.submit();
    });
})();
