function showMessage(element, message, isError = false) {
    element.setAttribute('role', isError ? 'alert' : 'status');
    element.textContent = message;
}

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
const actions = {
    reserve: { method: 'POST', pending: 'Booking...', status: 'active', label: 'Reserved', name: 'booking' },
    cancel: { method: 'PATCH', pending: 'Cancelling...', status: 'cancelled', label: 'Status: Cancelled', name: 'cancellation' },
    pickup: { method: 'PATCH', pending: 'Confirming...', status: 'collected', label: 'Status: Collected', name: 'pickup' },
};

document.querySelectorAll('[data-booking-action]').forEach((button) => {
    const action = actions[button.dataset.bookingAction];
    const item = button.closest('article');
    const status = item.querySelector('[data-booking-status]');
    const message = item.querySelector('[data-booking-message]');

    button.addEventListener('click', async () => {
        if (button.disabled) {
            return;
        }

        const originalLabel = button.textContent;
        button.disabled = true;
        button.textContent = action.pending;
        button.setAttribute('aria-busy', 'true');
        showMessage(message, '');

        try {
            const response = await fetch(button.dataset.bookingUrl, {
                method: action.method,
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({}),
                credentials: 'same-origin',
                redirect: 'error',
            });

            if (response.status === 401 || response.status === 419) {
                showMessage(message, 'Your session has expired. Refresh the page and log in again.', true);
                return;
            }

            if (response.status >= 500) {
                throw new Error('Booking could not be confirmed.');
            }

            const data = await response.json();

            if (!response.ok) {
                showMessage(message, data.errors?.booking?.[0] ?? data.message ?? 'Unable to complete this action.', true);
                return;
            }

            if (data.status !== action.status) {
                throw new Error('Unexpected booking status.');
            }

            status.textContent = action.label;
            showMessage(message, data.message);

            if (document.activeElement === button) {
                status.tabIndex = -1;
                status.focus({ preventScroll: true });
            }

            button.remove();
        } catch {
            showMessage(message, `Could not confirm the ${action.name}. Refresh the page to check its status before trying again.`, true);
        } finally {
            button.removeAttribute('aria-busy');
            button.disabled = false;
            button.textContent = originalLabel;
        }
    });
});
