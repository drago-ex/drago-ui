/**
 * Search dialog: Ctrl+K opens it, typing sends the query after a pause and a newer query aborts the older one,
 * so the results never come out of order.
 */
import { Modal } from 'bootstrap';

const dialog = '[data-search]';

export class Search {
	// ms after the last key
	static delay = 200;
	static _naja = null;
	static _bound = false;
	static _timer = null;

	static init(naja = window.naja) {
		this._naja = naja ?? this._naja;
		if (this._bound) {
			return;
		}

		this._bound = true;
		document.addEventListener('keydown', (event) => {
			if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
				const modal = document.querySelector(dialog);
				if (modal) {
					event.preventDefault();
					Modal.getOrCreateInstance(modal).show();
				}
			}
		});

		document.addEventListener('shown.bs.modal', (event) => {
			if (event.target.matches(dialog)) {
				event.target.querySelector('.modal-search-input').focus();
			}
		});

		document.addEventListener('input', (event) => {
			const input = event.target.closest?.(`${dialog} .modal-search-input`);
			if (input) {
				clearTimeout(this._timer);
				this._timer = setTimeout(() => this._search(input.closest(dialog), input.value), this.delay);
			}
		});

		// the form only holds the field, the results are links
		document.addEventListener('submit', (event) => {
			if (event.target.closest?.(dialog)) {
				event.preventDefault();
			}
		});
	}

	static _search(modal, text) {
		const url = new URL(modal.dataset.searchUrl, window.location.href);
		url.searchParams.set(modal.dataset.searchParameter, text.trim());
		this._naja.makeRequest('GET', url.toString(), null, { history: false, unique: 'search' })
			.catch(() => {
				// aborted by a newer query, or an error shown by the error handler
			});
	}
}
