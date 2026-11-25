import { Toast } from 'bootstrap';

/** Shows each new toast of the toast widget once and removes it from the page when it hides. */
export default class ToastHandler {
	initialize(naja) {
		const showNewToasts = () => {
			// toasts still visible from an earlier request are left alone
			document.querySelectorAll('.toast-container .toast:not([data-toast-shown])').forEach((toast) => {
				toast.dataset.toastShown = '1';
				toast.addEventListener('hidden.bs.toast', () => toast.remove(), { once: true });
				Toast.getOrCreateInstance(toast).show();
			});
		};

		naja.addEventListener('success', showNewToasts);
		showNewToasts();
	}
}
