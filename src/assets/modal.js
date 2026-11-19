import { Modal } from 'bootstrap';

/** Shows the modal whose id the server sends in payload.modal, hides every open modal on payload.close. */
export default class ModalHandler {
	initialize(naja) {
		naja.addEventListener('complete', ({ detail: { payload } }) => {
			if (payload?.modal) {
				const el = document.getElementById(payload.modal);
				const modal = el?.matches('.modal') ? el : el?.querySelector('.modal');
				if (modal) {
					Modal.getOrCreateInstance(modal).show();
				}
			}

			if (payload?.close) {
				document.querySelectorAll('.modal.show').forEach((modal) => Modal.getInstance(modal)?.hide());
			}
		});
	}
}
