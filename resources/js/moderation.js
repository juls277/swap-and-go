function showMessage(element, message, isError = false) {
    element.setAttribute('role', isError ? 'alert' : 'status');
    element.textContent = message;
}

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

document.querySelectorAll('[data-review-actions]').forEach((actions) => {
    const item = actions.closest('article');
    const buttons = [...actions.querySelectorAll('button')];
    const status = item.querySelector('[data-review-status]');
    const message = item.querySelector('[data-review-message]');
    const labels = { approved: 'Approved', rejected: 'Rejected' };

    buttons.forEach((button) => button.addEventListener('click', async () => {
        if (buttons.some((button) => button.disabled)) {
            return;
        }

        const originalLabel = button.textContent;
        buttons.forEach((button) => { button.disabled = true; });
        button.textContent = 'Saving...';
        actions.setAttribute('aria-busy', 'true');
        showMessage(message, '');

        try {
            const response = await fetch(actions.dataset.reviewUrl, {
                method: 'PATCH',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ status: button.value }),
                credentials: 'same-origin',
                redirect: 'error',
            });

            if (response.status === 401 || response.status === 419) {
                showMessage(message, 'Your session has expired. Refresh the page and log in again.', true);
                return;
            }

            if (response.status === 403) {
                showMessage(message, 'You do not have permission to review donations.', true);
                return;
            }

            if (response.status >= 500) {
                throw new Error('Review could not be confirmed.');
            }

            const data = await response.json();

            if (!response.ok) {
                showMessage(message, data.errors?.status?.[0] ?? data.message ?? 'Unable to save this review.', true);
                return;
            }

            if (!Object.hasOwn(labels, data.status)) {
                throw new Error('Unexpected review status.');
            }

            status.textContent = `Status: ${labels[data.status]}`;
            showMessage(message, data.message);

            if (actions.contains(document.activeElement)) {
                status.tabIndex = -1;
                status.focus({ preventScroll: true });
            }

            actions.remove();
        } catch {
            showMessage(message, 'Could not confirm the review. Refresh the page to check its status before trying again.', true);
        } finally {
            actions.removeAttribute('aria-busy');
            buttons.forEach((button) => { button.disabled = false; });
            button.textContent = originalLabel;
        }
    }));
});
