/** Disables the submit buttons (data-btn-submit) of an AJAX form while it is being sent. */
export default class SubmitDisableHandler {
	initialize(naja) {
		const init = (root) => {
			root.querySelectorAll('form').forEach((form) => {
				if (form._submitListener) {
					form.removeEventListener('submit', form._submitListener);
				}

				const listener = (event) => {
					if (!form.classList.contains('ajax')) {
						return;
					}

					if (form.checkValidity()) {
						form.querySelectorAll('[data-btn-submit]').forEach((button) => button.disabled = true);
					} else {
						event.preventDefault();
					}
				};

				form.addEventListener('submit', listener);
				form._submitListener = listener;
			});
		};

		init(document);
		naja.snippetHandler.addEventListener('afterUpdate', (e) => init(e.detail.snippet));

		// buttons of a form that was not redrawn (server-side errors, failed request) must work again
		naja.addEventListener('complete', () => {
			document.querySelectorAll('form.ajax [data-btn-submit]:disabled').forEach((button) => button.disabled = false);
		});
	}
}
