import { showNewToasts } from './toast.js';

const messages = {
	401: 'You are not authorized to perform this action.',
	403: 'You do not have the necessary permissions to perform this action.',
	404: 'Page not found.',
	500: 'Internal server error, please try again later.',
};

/**
 * Shows a failed Naja request (an HTTP error or no response) as a danger toast in the toast container of the layout,
 * with the markup of the widget msg-toast; an aborted request is not an error.
 */
export default class ErrorToastHandler {
	initialize(naja) {
		naja.addEventListener('error', (event) => {
			const container = document.querySelector('.toast-container');
			if (!container) {
				return;
			}

			const toast = document.createElement('div');
			toast.className = 'toast toast-status theme-danger';
			toast.setAttribute('role', 'alert');
			toast.setAttribute('aria-live', 'assertive');
			toast.setAttribute('aria-atomic', 'true');
			toast.dataset.bsAutohide = 'false';
			toast.innerHTML = `
				<i class="bi bi-dash-circle toast-status-icon" aria-hidden="true"></i>
				<div class="toast-status-body"><strong class="toast-status-title"></strong></div>
				<button type="button" class="btn-close" aria-label="Close" data-bs-dismiss="toast"></button>`;
			toast.querySelector('.toast-status-title').textContent = messages[event.detail.response?.status]
				?? 'An unexpected error occurred.';

			container.append(toast);
			showNewToasts();
		});
	}
}
