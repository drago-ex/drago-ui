import { Toast } from 'bootstrap';

/** Shows the toasts not shown yet; toasts still visible from an earlier request are left alone. */
export function showNewToasts() {
	document.querySelectorAll('.toast-container .toast:not([data-toast-shown])').forEach((toast) => {
		toast.dataset.toastShown = '1';
		toast.addEventListener('hidden.bs.toast', () => toast.remove(), { once: true });
		Toast.getOrCreateInstance(toast).show();
	});
}


/** Shows the toasts of the widget msg-toast, on the load of the page and after every Naja request. */
export default class ToastHandler {
	initialize(naja) {
		naja.addEventListener('success', showNewToasts);
		showNewToasts();
	}
}
