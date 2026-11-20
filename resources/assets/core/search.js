/**
 * Search: the search dialog of the administration (SearchControl, .modal-search of compostrap).
 *
 * - Ctrl+K (Cmd+K) opens it from anywhere, like in the demo of compostrap; the field gets the focus.
 * - Typing asks the signal of the component after a short pause, by Naja without the history; a newer text aborts
 *   the older request (unique), so results never come out of order.
 *
 * Everything is delegated from the document, so it is bound once and survives the redrawn results.
 */
import { Modal } from 'bootstrap';

const dialog = '[data-search]';

export class Search {
	// the pause after the last key before the search is sent (ms)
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

	/** Sends the text to the component; its snippet with the results comes back. */
	static _search(modal, text) {
		const url = new URL(modal.dataset.searchUrl, window.location.href);
		url.searchParams.set(modal.dataset.searchParameter, text.trim());
		this._naja.makeRequest('GET', url.toString(), null, { history: false, unique: 'search' })
			.catch(() => {
				// aborted by a newer text, or an error that the error handler of the project shows
			});
	}
}
